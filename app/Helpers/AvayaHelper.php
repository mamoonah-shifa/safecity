<?php

namespace App\Helpers;

use App\Entities\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Throwable;

class AvayaHelper
{

	public static function authorize()
	{
		return env('AVAYA_AUTHORIZE_TOKEN');
		try {
			$response = [];
			$url = env('AVAYA_AUTHORIZE_URL');

			$data = [
				"username" => env('AVAYA_USERNAME'),
				"password" => env('AVAYA_PASSWORD')
			];
			// return json_encode($data);
			$encodedData = json_encode($data);

			$headers = [
				'Content-Type: application/json',
			];

			$ch = curl_init();

			curl_setopt($ch, CURLOPT_URL, $url);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
			curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
			// Disabling SSL Certificate support temporarly
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $encodedData);
			// Execute post
			$response = CurlHelper::exec($ch);
			Log::info($response);
			return $response;
		} catch (Throwable $e) {
			Log::error($e);
			$response['messages']['errors'] = [$e->getMessage()];
			return response()->json($response, Response::HTTP_INTERNAL_SERVER_ERROR);
		}
	}


	public static function createSession($basicAuthorizeToken)
	{
		try {
			$response = [];
			$url = env('AVAYA_CREATE_SESSION_URL');

			$data = [
				"switchName" => env('AVAYA_SWITCH_NAME'),
				"timeOut" => 300
			];
			// return json_encode($data);
			$encodedData = json_encode($data);

			$headers = [
				'Authorization:' . "Basic {$basicAuthorizeToken}",
				'Content-Type: application/json',
			];

			$ch = curl_init();

			curl_setopt($ch, CURLOPT_URL, $url);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
			curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
			// Disabling SSL Certificate support temporarly
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $encodedData);
			// Execute post
			$response = CurlHelper::exec($ch);
			Log::info($response);
			return $response;
		} catch (Throwable $e) {
			Log::error($e);
			$response['messages']['errors'] = [$e->getMessage()];
			return response()->json($response, Response::HTTP_INTERNAL_SERVER_ERROR);
		}
	}


	public static function makeCall($extensionFrom, $extensionTo)
	{
		Log::debug('makeCall()');

		try {
			$response = [];
			$url = env('AVAYA_TELEPHONY_ADDRESS_URL');
			$url .= "/{$extensionFrom}?action=call&to={$extensionTo}";
			Log::debug($url);

			$basicAuthorizeToken = self::authorize();
			Log::debug($basicAuthorizeToken);

			$createSessionResponse = self::createSession($basicAuthorizeToken);
			if ($createSessionResponse['http_code'] !=  200) {
				Log::debug($createSessionResponse);
				return $createSessionResponse;
			}

			Log::info($createSessionResponse['response_body']['token']);
			$bearerToken = $createSessionResponse['response_body']['token'];
			
			$data = [];

			$encodedData = json_encode($data);

			$headers = [
				'Authorization:' . "Bearer {$bearerToken}",
				'Content-Type: application/json',
			];

			$ch = curl_init();

			curl_setopt($ch, CURLOPT_URL, $url);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
			curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
			// Disabling SSL Certificate support temporarly
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $encodedData);
			// Execute post
			$response = CurlHelper::exec($ch);
			Log::info($response);
			return $response;
		} catch (Throwable $e) {
			Log::error($e);
			$response['messages']['errors'] = [$e->getMessage()];
			return response()->json($response, Response::HTTP_INTERNAL_SERVER_ERROR);
		}
	}
}
