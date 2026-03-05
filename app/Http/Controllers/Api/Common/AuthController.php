<?php

namespace App\Http\Controllers\Api\Common;

use App\Enums\DeviceType;
use App\Helpers\CommonHelper;
use App\Helpers\UserHelper;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\BaseController;
use App\Models\Location;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\UserLogin;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\DB;
use Throwable;

class AuthController extends BaseController implements ShouldQueue
{

    public function __construct()
    {
        parent::__construct(new User());
    }

    /**
     * User sign-in
     *
     * @return \Illuminate\Http\Response
     */
    public function signin(Request $request)
    {
        try {
            $reqParams = CommonHelper::filterEmptyValues(
                $request->json()->all()
            );
            Log::info('signin request', $reqParams);
            /* // validate credentials
            $user = User::where('email', $reqParams['email'])->first();

            if (!$user) {
                dd('Email database me nahi mila');
            }

            dd(Hash::check($reqParams['password'], $user->password)); */
            $validationMessages = [
                'email.required' => 'Email is required.',
                'email.max' => 'Email is too long.',
                'password.required' => 'Password is required.',
                'password.max' => 'Password is too long.',
            ];

            $validationRules = [
                'email' => 'required|max:191',
                'password' => 'required|max:191',
            ];

            $validator = Validator::make(
                $reqParams,
                $validationRules,
                $validationMessages
            );

            if ($validator->fails()) {
                return $this->sendBadRequest(
                    $validator->errors()
                );
            }

            // validate credentials
            if (!Auth::attempt(['email' => $reqParams['email'], 'password' => $reqParams['password']])) {
                return $this->sendBadRequest(
                    [
                        'general' => [
                            'The combination of user ID and password entered is invalid.',
                        ],
                    ]
                );
            }

            $user = Auth::user();
            if (!$user->is_active || $user->is_block) {
                return $this->sendBadRequest(
                    [
                        'general' => [
                            'Account is inactive or blocked. Please contact support.',
                        ],
                    ]
                );
            }

            if (!empty($reqParams['fcm_token'])) {
                $user->fcm_token = $reqParams['fcm_token'];
            }
            try {
                $userLogin = new UserLogin([
                    'user_id' => $user->id,
                    'full_name' => $user->full_name,
                    'login_dt' => now()->toDateTimeString(),
                    'location_id' => $user->location_ids[0] ?? null,
                    'is_in' => true,
                    'location_id_name' => optional(Location::find($user->location_ids[0] ?? null))->name,
                ]);
                $userLogin->save();
            } catch (Throwable $ex) {
                Log::error('Failed to save user login entry', ['error' => $ex->getMessage()]);
            }

            // 🔹 Update last login timestamp
            $user->last_login = now()->toDateTimeString();
            $user->save();
            // send response
            $response = [];
            $response['user'] = $user;
            $response['user']['token'] = $user->createToken(DeviceType::WEB_APP)->plainTextToken;

            return $this->sendOk($response);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }

    public function updateLocation(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $user = Auth::user();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized user.',
            ], 401);
        }

        $user->update([
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        // Return response
        return response()->json([
            'status' => true,
            'message' => 'User location updated successfully.',
            'data' => [
                'user_id' => $user->id,
                'latitude' => $user->latitude,
                'longitude' => $user->longitude,
            ]
        ], 200);
    }

    /**
     * return sign-in user
     *
     * @return \Illuminate\Http\Response
     */
    public function findMe(Request $request)
    {
        try {
            // send response
            $response = [];
            $response['user'] = Auth::user();
            return $this->sendOk($response);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }

    /**
     * Update sign-in user
     *
     * @return \Illuminate\Http\Response
     */
    public function updateMe(Request $request)
    {
        try {
            $response = [];
            $reqParams = array_filter($request->json()->all());
            $reqParams = Arr::only($reqParams, ['full_name']);

            $validationMessages = [
                'full_name.required' => 'Full name is required.',
                'full_name.max' => 'Full name is too long.',
            ];

            $validationRules = [
                'full_name' => 'required|max:191',
            ];
            $validator = Validator::make(
                $reqParams,
                $validationRules,
                $validationMessages
            );
            if ($validator->fails()) {
                return $this->sendBadRequest(
                    $validator->errors()
                );
            }

            $user = Auth::user();

            // update store
            $user->update($reqParams);

            $response['user'] = $user;
            return $this->sendOk($response);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }

    /**
     * Update sign-in user Password
     *
     * @return \Illuminate\Http\Response
     */
    public function signInUserUpdatePassword(Request $request)
    {
        try {
            $response = [];
            $reqParams = array_filter($request->json()->all());
            $reqParams = Arr::only($reqParams, [
                // 'old_password',
                'new_password',
                'confirm_password',
            ]);

            //Validate request Messages
            $validationMessages = [
                // 'old_password.required' => 'Old Password is required.',
                // 'old_password.max' => 'Old Password is too long.',
                'new_password.required' => 'New Password is required.',
                'new_password.max' => 'New Password is too long.',
                'confirm_password.same' => 'Password Confirmation should match the Password.',
                'confirm_password.max' => 'Confirm password is too long.'
            ];

            //Validate Rules
            $validationRules = [
                // 'old_password' => ['required', 'max:191'],
                'new_password' => ['required', 'max:191'],
                'confirm_password' => ['required', 'max:191', 'same:new_password'],
            ];

            $validator = Validator::make(
                $reqParams,
                $validationRules,
                $validationMessages
            );
            if ($validator->fails()) {
                return $this->sendBadRequest(
                    $validator->errors()
                );
            }

            $user = Auth::user();

            // Check the password matches
            /* if (!Hash::check($reqParams['old_password'], $user['password'])) {
                return $this->sendBadRequest(
                    'Old Password is Wrong!'
                );
            } */

            // update password
            $user->update([
                'password' => Hash::make($reqParams['new_password']),
            ]);

            $response['user'] = $user;
            return $this->sendOk($response);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }

    /**
     * Send OTP via email
     *
     * @return \Illuminate\Http\Response
     */
    public function sendEmailOtpUsingEmail(Request $request)
    {
        try {
            $reqParams = array_filter($request->json()->all());
            $reqParams = Arr::only($reqParams, ['email']);

            //Validate request
            $validationMessages = [
                'email.required' => 'Email is required.',
                'email.max' => 'Email is too long.',
            ];

            $validationRules = [
                'email' => ['required|max:191|email'],
            ];
            $validator = Validator::make($validationRules, $validationMessages);
            if ($validator->fails()) {
                return $this->sendBadRequest(
                    $validator->errors()
                );
            }

            // check if the email is exist
            $user = User::where('email', $reqParams['email'])->first();
            if (!$user) {
                return $this->sendBadRequest(
                    ['email' => 'Email not found']
                );
            }

            // Adding OTP code into 'email_otp_code' in DB
            $user->update(['email_otp_code' => UserHelper::generateOTPCode()]);

            try {
                // dispatch(new SendEmailOtpJob($user));
                return $this->sendOk([]);
            } catch (Throwable $em) {
                Log::error($em);
            }

            return $this->sendOk([]);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }

    /**
     * verify Email OTP
     *
     * @return \Illuminate\Http\Response
     */
    public function verifyEmailOtp(Request $request)
    {
        try {
            $reqParams = array_filter($request->json()->all());
            $reqParams = Arr::only($reqParams, ['email_otp_code']);

            // Validate Request
            $validationMessages = [
                'email_otp_code.required' => 'OTP is required.',
                'email_otp_code.max' => 'OTP is required.',
            ];

            $validationRules = [
                'email_otp_code' => ['required|max:6|numeric'],
            ];

            $validator = Validator::make($validationRules, $validationMessages);
            if ($validator->fails()) {
                return $this->sendBadRequest(
                    $validator->errors()
                );
            }

            // check if the user OTP entered is Same with DB OTP field
            $user = User::where(
                'email_otp_code',
                $reqParams['email_otp_code']
            )->first();
            if (!$user) {
                return $this->sendBadRequest(
                    ['email_otp_code' => 'The OTP is not matched']
                );
            }

            // if OTP is correct Then Verified
            $user->update(['email_otp_verified' => 1]);

            // send response
            $response = [];
            $response['user'] = $user;
            $response['user']['token'] = $user->createToken(
                'MyApp'
            )->plainTextToken;
            return $this->sendOk($response);
        } catch (Throwable $e) {
            log::error($e);
            return $this->sendInternalServerError($e);
        }
    }

    /**
     * Update Password user
     *
     * @return \Illuminate\Http\Response
     */
    public function updatePassword(Request $request)
    {
        try {
            $response = [];
            $reqParams = array_filter($request->json()->all());
            $reqParams = Arr::only($reqParams, [
                'new_password',
                'confirm_new_password',
            ]);

            // Validate request
            $validationMessages = [
                'new_password.required' => 'Password is required',
                'new_password.max' => 'Password is too long',
                'confirm_new_password.same' => 'Password confirmation should match the Password.',
                'confirm_new_password.max' => 'Confirm password is too long.',
            ];

            $validationRules = [
                'new_password' => ['required', 'max:191'],
                'confirm_new_password' => ['required', 'max:191', 'same:new_password'],
            ];
            $validator = Validator::make(
                $reqParams,
                $validationRules,
                $validationMessages
            );
            if ($validator->fails()) {
                return $this->sendBadRequest(
                    $validator->errors()
                );
            }

            //check the newPassword with ConfirmPassword
            if (
                $reqParams['new_password'] != $reqParams['confirm_new_password']
            ) {
                return $this->sendBadRequest(
                    ['Password Not Matched!']
                );
            }

            $user = Auth::user();

            if (!$user) {
                return $this->sendBadRequest(
                    ['Please Sign Up First!']
                );
            }

            // update password
            $user->update([
                'password' => Hash::make($reqParams['new_password']),
            ]);

            $response['user'] = $user;
            return $this->sendOk($response);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }

    /**
     * Sign Out user
     *
     * @return \Illuminate\Http\Response
     */
    public function signout(Request $request)
    {
        try {
            $reqParams = array_filter($request->json()->all());
            $reqParams = Arr::only($reqParams, ['id', 'token']);

            // remove current access token only
            $request
                ->user()
                ->currentAccessToken()
                ->delete();

            return $this->sendOk([]);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }

    public function checkAppVersion (Request $request)
    {
        $request->validate([
            'version_number' => 'required|string',
        ]);

        $currentVersion = $request->version_number;

        // latest version from DB
        $latestVersion = DB::table('app_setting')
            ->where('key', 'version_number')
            ->where('status', 'Updated')
            ->orderByDesc('id')
            ->value('value');

        if (!$latestVersion) {
            return response()->json([
                'success' => false,
                'message' => 'Latest version not found'
            ], 404);
        }

        // Version matched
        if ($currentVersion === $latestVersion) {
            return response()->json([
                'success' => true,
                'message' => 'Your app is up to date',
                'current_version' => $currentVersion,
                'latest_version' => $latestVersion
            ]);
        }

        $apkUrl = env('APP_IP') . '/CAD.apk';

        return response()->json([
            'success' => false,
            'message' => 'Your app version is outdated. Please update to the latest version.',
            'current_version' => $currentVersion,
            'latest_version' => $latestVersion,
            'download_url' => $apkUrl
        ], 426);
    }
}
