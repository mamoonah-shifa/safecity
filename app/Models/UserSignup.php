<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Hash;
use App\Enums\UserType;
use Laravel\Sanctum\HasApiTokens;


/**
 * Class UserSignup
 *
 * @property int $id
 * @property string $full_name
 * @property string $username
 * @property string $email
 * @property string $phone
 * @property string|null $dial_code
 * @property string $cnic
 * @property string|null $gender
 * @property string $password
 * @property string $user_type_id
 * @property bool $status
 * @property string|null $email_otp_code
 * @property bool $email_otp_verified
 * @property string|null $phone_otp_code
 * @property bool $phone_otp_verified
 * @property string|null $fcm_token
 * @property \Carbon\Carbon|null $last_login
 * @property \Carbon\Carbon|null $created_at
 * @property \Carbon\Carbon|null $updated_at
 */

class UserSignup extends Authenticatable
{
	use HasApiTokens;
	protected $table = 'user_signup';
	protected $guarded = [];
	public $timestamps = true;

	protected $fillable = [
		'full_name',
		'username',
		'email',
		'phone',
		'dial_code',
		'cnic',
		'gender',
		'user_type_id',
		'status',
		'password',
		'email_otp_code',
		'email_otp_verified',
		'phone_otp_code',
		'phone_otp_verified',
		'vehicle_number_plate',
		'registration_certificate_number',
		'fcm_token',
		'last_login'
	];

	protected $hidden = [
		'password',
		'remember_token',
		'email_otp_code',
	];

	protected $casts = [
		'user_type_id'       => 'integer',
		'status'             => 'boolean',
		'email_otp_verified' => 'boolean',
		'last_login'         => 'datetime',
	];

	/**
	 * ACCESSORS
	 */
	public function getGenderAttribute($value)
	{
		return $value ? strtolower($value) : null;
	}


	/**
	 * HELPERS
	 */
	public function isCitizen(): bool
	{
		return in_array($this->user_type_id, [
			UserType::CITIZEN_PORTAL_APP_USER,
			UserType::CITIZEN_PORTAL_GUEST_USER
		]);
	}

	/**
	 * OTP HELPERS
	 */
	// public function generateEmailOtp()
	// {
	// 	$this->update([
	// 		'email_otp_code' => rand(100000, 999999),
	// 		'email_otp_verified' => false
	// 	]);
	// }

	// public function verifyOtp($otp): bool
	// {
	// 	if ($this->email_otp_code == $otp) {
	// 		$this->update([
	// 			'email_otp_verified' => true,
	// 			'email_otp_code' => null
	// 		]);
	// 		return true;
	// 	}
	// 	return false;
	// }

	/**
	 * FCM TOKEN
	 */
	public function updateFcmToken($token)
	{
		$this->update([
			'fcm_token' => $token
		]);
	}

	public function clearFcmToken()
	{
		$this->update([
			'fcm_token' => null
		]);
	}

	/**
	 * Password Hash
	 */
	public function setPasswordAttribute($value)
	{
		$this->attributes['password'] = Hash::make($value);
	}
}
