<?php

namespace App\Http\Controllers\Api\Web;

use App\Enums\DeviceType;
use App\Helpers\UserHelper;
use App\Http\Controllers\Api\BaseController;
use App\Models\UserLogin;
use App\Models\UserSignup;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class UserController extends BaseController
{
    public function __construct()
    {
        parent::__construct(new UserSignup());
    }

    /**
     * SIGN UP
     */
    public function startSignup(Request $request)
    {
        try {
            $reqParams = $request->only(['cnic', 'phone', 'dial_code', 'username']);

            $validator = Validator::make($reqParams, [
                'cnic' => ['required', 'regex:/^\d{5}-\d{7}-\d{1}$/', 'unique:users,cnic'],
                'phone' => 'required|unique:users,mobile_number',
                'dial_code' => 'required',
                'username' => 'required|unique:users,username'
            ]);

            if ($validator->fails()) {
                return $this->sendBadRequest($validator->errors());
            }

            $otp = '12345'; // DEV MODE

            $signup = UserSignup::updateOrCreate(
                ['cnic' => $reqParams['cnic']],
                [
                    'phone' => $reqParams['phone'],
                    'dial_code' => $reqParams['dial_code'],
                    'username' => $reqParams['username'],
                    'phone_otp_code' => $otp,
                    'phone_otp_verified' => 0,
                    'status' => 0
                ]
            );

            return $this->sendOk([
                'message' => 'OTP sent successfully',
                'cnic' => $signup->cnic
            ]);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }

    public function verifySignupOtp(Request $request)
    {
        try {
            $reqParams = $request->only(['cnic', 'otp']);

            $validator = Validator::make($reqParams, [
                'cnic' => 'required',
                'otp' => 'required'
            ]);

            if ($validator->fails()) {
                return $this->sendBadRequest($validator->errors());
            }

            $user = UserSignup::where('cnic', $reqParams['cnic'])
                ->where('phone_otp_code', $reqParams['otp'])
                ->first();

            if (!$user) {
                return $this->sendBadRequest(['otp' => 'Invalid OTP']);
            }

            $user->update(['phone_otp_verified' => 1]);

            return $this->sendOk(['message' => 'OTP verified']);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }

    public function saveVehicleInfo(Request $request)
    {
        try {
            $reqParams = $request->only([
                'cnic',
                'vehicle_number_plate',
                'registration_certificate_number'
            ]);

            $validator = Validator::make($reqParams, [
                'cnic' => 'required',
                'vehicle_number_plate' => 'required',
                'registration_certificate_number' => 'required'
            ]);

            if ($validator->fails()) {
                return $this->sendBadRequest($validator->errors());
            }

            $user = UserSignup::where('cnic', $reqParams['cnic'])
                ->where('phone_otp_verified', 1)
                ->first();

            if (!$user) {
                return $this->sendBadRequest(['otp' => 'OTP not verified']);
            }

            $user->update([
                'vehicle_number_plate' => $reqParams['vehicle_number_plate'],
                'registration_certificate_number' => $reqParams['registration_certificate_number']
            ]);

            return $this->sendOk(['message' => 'Vehicle info saved']);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }

    public function completeSignup(Request $request)
    {
        try {
            $reqParams = $request->only([
                'cnic',
                'password',
                'password_confirmation'
            ]);

            $validator = Validator::make($reqParams, [
                'cnic' => 'required',
                'password' => 'required|min:6|confirmed'
            ]);

            if ($validator->fails()) {
                return $this->sendBadRequest($validator->errors());
            }

            DB::beginTransaction();

            $signup = UserSignup::where('cnic', $reqParams['cnic'])
                ->where('phone_otp_verified', 1)
                ->first();

            if (!$signup) {
                return $this->sendBadRequest(['error' => 'OTP not verified']);
            }

            $hashedPassword = Hash::make($reqParams['password']);

            // Create in users table
            $userId = DB::table('users')->insertGetId([
                // 'full_name' => $signup->full_name,
                // 'email' => $signup->email, 
                'username' => $signup->username,
                'mobile_number' => $signup->phone,
                'dial_code' => $signup->dial_code,
                'cnic' => $signup->cnic,
                'password' => $hashedPassword,
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $signup->update([
                'password' => $hashedPassword,
                'status' => 1
            ]);

            DB::commit();

            $user = \App\Models\User::find($userId);

            $token = $user->createToken(DeviceType::WEB_APP)->plainTextToken;

            return $this->sendOk([
                'message' => 'Signup completed successfully',
                'token' => $token
            ]);
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }

    /**
     * SIGN IN
     */
    public function signin(Request $request)
    {
        try {
            $reqParams = array_filter($request->json()->all());

            $validator = Validator::make($reqParams, [
                'cnic' => ['required', 'regex:/^\d{5}-\d{7}-\d{1}$/'],
                'password' => 'required',
            ]);

            if ($validator->fails()) {
                return $this->sendBadRequest($validator->errors());
            }

            if (!Auth::attempt(['cnic' => $reqParams['cnic'], 'password' => $reqParams['password']])) {
                return $this->sendBadRequest(['general' => ['Invalid credentials']]);
            }

            $user = Auth::user();
            if (!$user->status) {
                return $this->sendBadRequest(['general' => ['Account is inactive']]);
            }

            // if (!empty($reqParams['fcm_token'])) {
            //     $user->fcm_token = $reqParams['fcm_token'];
            // }

            /** update users tbale*/
            $user->last_login = now();
            $user->save();

            /**update user_signup table */
            UserSignup::where('cnic', $user->cnic)
                ->update([
                    'last_login' => now()
                ]);

            try {
                $userLogin = new UserLogin([
                    'user_id' => $user->id,
                    'full_name' => $user->full_name,
                    'login_dt' => now(),
                    'is_in' => true,
                ]);
                $userLogin->save();
            } catch (Throwable $ex) {
                Log::error('Failed to save user login', ['error' => $ex->getMessage()]);
            }

            $token = $user->createToken(DeviceType::WEB_APP)->plainTextToken;

            return $this->sendOk([
                'user' => $user,
                'token' => $token
            ]);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }

    /**
     * Signout user
     */
    public function signout(Request $request)
    {
        try {
            $reqParams = array_filter($request->json()->all());
            $reqParams = Arr::only($reqParams, ['id', 'token']);

            $user = $request->user();
            $user->update([
                'last_logout' => now()
            ]);
            // remove current access token only
            $user->currentAccessToken()->delete();

            return $this->sendOk([]);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }

    /**
     * Update signed-in user password
     */
    // public function updatePassword(Request $request)
    // {
    //     try {
    //         $reqParams = array_filter($request->json()->all());
    //         $reqParams = Arr::only($reqParams, ['new_password','confirm_new_password']);

    //         $validator = Validator::make($reqParams, [
    //             'new_password' => 'required|max:191',
    //             'confirm_new_password' => 'required|max:191|same:new_password'
    //         ], [
    //             'new_password.required' => 'Password is required',
    //             'confirm_new_password.same' => 'Password confirmation should match the Password',
    //         ]);

    //         if ($validator->fails()) {
    //             return $this->sendBadRequest($validator->errors());
    //         }

    //         $user = Auth::user();
    //         $user->update(['password' => Hash::make($reqParams['new_password'])]);

    //         return $this->sendOk(['user' => $user]);
    //     } catch (Throwable $e) {
    //         Log::error($e);
    //         return $this->sendInternalServerError($e);
    //     }
    // }

    /**
     * FORGET PASSWORD - SEND OTP (DEV PHASE)
     */
    public function forgetPassword(Request $request)
    {
        try {
            $reqParams = $request->only(['phone', 'dial_code']);

            $validator = Validator::make($reqParams, [
                'phone' => 'required',
                'dial_code' => 'required'
            ]);

            if ($validator->fails()) {
                return $this->sendBadRequest($validator->errors());
            }

            $user = UserSignup::where('phone', $reqParams['phone'])
                ->where('dial_code', $reqParams['dial_code'])
                ->first();

            if (!$user) {
                return $this->sendBadRequest(['phone' => 'Phone number not found']);
            }

            $otp = '12345'; // DEV MODE, production me SMS call hoga

            $user->update([
                'phone_otp_code' => $otp,
                'phone_otp_verified' => 0
            ]);

            // Production me: SmsService::send($user->phone, "Your OTP is {$otp}");

            return $this->sendOk([
                'message' => 'OTP sent successfully (DEV MODE)',
                'phone' => $user->phone,
                'dial_code' => $user->dial_code
            ]);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }


    public function verifyForgetPasswordOtp(Request $request)
    {
        try {
            $reqParams = $request->only(['phone', 'dial_code', 'otp']);

            $validator = Validator::make($reqParams, [
                'phone' => 'required',
                'dial_code' => 'required',
                'otp' => 'required'
            ]);

            if ($validator->fails()) {
                return $this->sendBadRequest($validator->errors());
            }

            $user = UserSignup::where('phone', $reqParams['phone'])
                ->where('dial_code', $reqParams['dial_code'])
                ->where('phone_otp_code', $reqParams['otp'])
                ->first();

            if (!$user) {
                return $this->sendBadRequest(['otp' => 'Invalid OTP']);
            }

            $user->update([
                'phone_otp_verified' => 1
            ]);

            return $this->sendOk([
                'message' => 'OTP verified successfully'
            ]);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }


    public function resetPassword(Request $request)
    {
        try {
            $reqParams = $request->only(['phone', 'dial_code', 'new_password', 'confirm_password']);

            $validator = Validator::make($reqParams, [
                'phone' => 'required',
                'dial_code' => 'required',
                'new_password' => 'required|min:6',
                'confirm_password' => 'required|same:new_password'
            ]);

            if ($validator->fails()) {
                return $this->sendBadRequest($validator->errors());
            }

            $user = UserSignup::where('phone', $reqParams['phone'])
                ->where('dial_code', $reqParams['dial_code'])
                ->where('phone_otp_verified', 1)
                ->first();

            if (!$user) {
                return $this->sendBadRequest(['otp' => 'OTP not verified']);
            }

            $hashedPassword = Hash::make($reqParams['new_password']);

            // Update UserSignup
            $user->update([
                'password' => $hashedPassword,
                'phone_otp_code' => null,
                'phone_otp_verified' => 0
            ]);

            // Update users table
            DB::table('users')
                ->where('mobile_number', $user->phone)
                ->where('dial_code', $user->dial_code)
                ->update([
                    'password' => $hashedPassword,
                    'updated_at' => now()
                ]);

            return $this->sendOk(['message' => 'Password reset successfully']);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }
}
