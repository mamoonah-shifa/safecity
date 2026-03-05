<?php

namespace App\Helpers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Throwable;

class TilismHelper
{
	/**
	 * Sends an SMS message via the Tilism SMS API.
	 *
	 * @param string $mobile_number The recipient's mobile number.
	 * @param string $message The SMS message content.
	 * @return \Illuminate\Http\JsonResponse Returns an HTTP JSON response indicating success or failure.
	 */
	public static function sendSms($mobile_number, $message)
	{
		try {
			$url = env('TILISM_URL');
			$username = env('TILISM_USERNAME');
			$password = env('TILISM_PASSWORD');
			$sender = env('TILISM_SENDER');

			if (empty($url)) {
				Log::error('TILISM_URL environment variable is not set.');
				return ResponseHelper::sendBadRequest(['general' => ['Tilism URL not configured in environment.']], Response::HTTP_INTERNAL_SERVER_ERROR);
			}
			if (empty($username) || empty($password) || empty($sender)) {
				Log::error('TILISM_USERNAME, TILISM_PASSWORD, or TILISM_SENDER environment variables are not fully set.');
				return ResponseHelper::sendBadRequest(['general' => ['Tilism API credentials not fully configured in environment.']], Response::HTTP_INTERNAL_SERVER_ERROR);
			}

			$data = [
				"mobileno" => $mobile_number,
				"msgid" => "xxxxxxxx", // Consider generating a unique ID here if required by Tilism API
				"sender" => $sender,
				"message" => $message
			];

			Log::info('Sending SMS via Tilism API with data: ' . json_encode($data));

			$encodedData = json_encode($data);

			$headers = [
				'Authorization:' . base64_encode($username . ':' . $password),
				'Content-Type: application/json',
			];

			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $url);
			curl_setopt($ch, CURLOPT_POST, true);
			curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
			curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $encodedData);

			// Execute curl
			// Assuming CurlHelper::exec($ch) returns an array like ['http_code' => int, 'response_body' => string, 'error' => string|null]
			$curlResponse = CurlHelper::exec($ch);

			if ($curlResponse['http_code'] != 200 && $curlResponse['http_code'] != 201) {
				Log::debug('Tilism API returned non-success HTTP code: ' . $curlResponse['http_code'] . ' with response: ' . $curlResponse['response_body']);
				return ResponseHelper::sendBadRequest(
					['general' => ['Failed to send SMS: Tilism API returned status ' . $curlResponse['http_code'] . '. Error: ' . ($curlResponse['error'] ?? 'No specific error from cURL.')]],
					Response::HTTP_INTERNAL_SERVER_ERROR
				);
			}

			return ResponseHelper::sendResponse(json_decode($curlResponse['response_body'], true), 'SMS sent successfully.', Response::HTTP_OK);
		} catch (Throwable $e) {
			Log::error('An error occurred in TilismHelper::sendSms: ' . $e->getMessage());
			return ResponseHelper::sendBadRequest(['general' => [$e->getMessage()]], Response::HTTP_INTERNAL_SERVER_ERROR);
		}
	}
}
