<?php

namespace App\Helpers;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Enums\CentralUserType;
use App\Enums\DeviceType;
use App\Enums\TenantUserType;
use App\Models\CentralUser;
use App\Models\PersonalAccessToken;
use App\Models\Store;
use App\Models\Tenant;
use App\Models\TenantUser;
use App\Models\UserStore;
use App\Models\User;
use Throwable;

class UserHelper
{
	public static function generateAuthToken(): string
	{
		return base64_encode(Str::random(40));
	}

	public static function generateOTPCode(): int
	{
		return rand(100000, 999999);
	}
}
