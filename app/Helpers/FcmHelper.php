<?php

namespace App\Helpers;

use App\Models\User;
use Illuminate\Support\Facades\Log;
use Throwable;
use App\Helpers\ResponseHelper;
use Illuminate\Http\Response;

class FcmHelper
{
	public static function sendNotification($type, $receiver_user_ids, $message, $data)
	{
		try {
			$url = env('FCM_URL');
			if (empty($url)) {
				Log::error('FCM_URL environment variable is not set.');
				return ResponseHelper::sendBadRequest(['general' => ['FCM URL not configured in environment.']], Response::HTTP_INTERNAL_SERVER_ERROR);
			}

			$fcmToken = User::whereIn('id', $receiver_user_ids)->pluck('fcm_token')->filter()->values();

			if ($fcmToken->isEmpty()) {
				return ResponseHelper::sendResponse([], 'No valid FCM tokens found for the specified users.', Response::HTTP_OK);
			}

			$serverKey = env('FCM_KEY');
			if (empty($serverKey)) {
				Log::error('FCM_KEY environment variable is not set.');
				return ResponseHelper::sendBadRequest(['general' => ['FCM Server Key not configured in environment.']], Response::HTTP_INTERNAL_SERVER_ERROR);
			}

			$fcmData = [
				"registration_ids" => $fcmToken->toArray(),
				"notification" => [
					"title" => $message,
				],
				"data" => $data,
			];

			$encodedData = json_encode($fcmData);

			$headers = [
				'Authorization:key=' . $serverKey,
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

			$result = curl_exec($ch);

			if ($result === FALSE) {
				$error = curl_error($ch);
				curl_close($ch);
				Log::error('cURL failed for FCM notification: ' . $error);
				return ResponseHelper::sendBadRequest(['general' => ['Failed to send FCM notification due to cURL error: ' . $error]], Response::HTTP_INTERNAL_SERVER_ERROR);
			}

			curl_close($ch);

			return ResponseHelper::sendResponse(json_decode($result, true), 'FCM notification sent successfully.', Response::HTTP_OK);
		} catch (Throwable $e) {
			Log::error($e);
			return ResponseHelper::sendBadRequest(['general' => [$e->getMessage()]], Response::HTTP_INTERNAL_SERVER_ERROR);
		}
	}
}
