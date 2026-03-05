<?php

namespace App\Helpers;

use App\Enums\NotificationType;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Throwable;

class WebSocketClientHelper
{
	public static function notifyAlert($data)
	{
		Log::info('WebSocketClientHelper::notifyAlert()');
		try {
			$response = [];
			$url = env('WEB_SOCKET_URL_NOTIFY_ALERT');
			Log::debug($url);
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
			$result = curl_exec($ch);
			if ($result === FALSE) {
				Log::info(curl_error($ch));
				return $response['messages']['errors'] = [curl_error($ch)];
			}
			// Close connection
			curl_close($ch);
			// FCM response
			Log::info($result);
			return $result;
		} catch (Throwable $e) {
			Log::error($e);
			$response['messages']['errors'] = [$e->getMessage()];
			return response()->json($response, Response::HTTP_INTERNAL_SERVER_ERROR);
		}
	}
	public static function notifyIncidentAlert($data)
	{
		Log::info('WebSocketClientHelper::notifyIncidentAlert()');
		try {
			$response = [];
			$url = env('WEB_SOCKET_URL_NOTIFY_INCIDENT_ALERT');
			Log::debug($url);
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
			$result = curl_exec($ch);
			if ($result === FALSE) {
				Log::info(curl_error($ch));
				return $response['messages']['errors'] = [curl_error($ch)];
			}
			// Close connection
			curl_close($ch);
			// FCM response
			Log::info($result);
			return $result;
		} catch (Throwable $e) {
			Log::error($e);
			$response['messages']['errors'] = [$e->getMessage()];
			return response()->json($response, Response::HTTP_INTERNAL_SERVER_ERROR);
		}
	}
	public static function notifyIncidentVerification($data)
	{
		Log::info('WebSocketClientHelper::notifyIncidentVerification()');
		try {
			$response = [];
			$url = env('WEB_SOCKET_URL_NOTIFY_INCIDENT_VERIFICATION');
			Log::debug($url);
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
			$result = curl_exec($ch);
			if ($result === FALSE) {
				Log::info(curl_error($ch));
				return $response['messages']['errors'] = [curl_error($ch)];
			}
			// Close connection
			curl_close($ch);
			// FCM response
			Log::info($result);
			return $result;
		} catch (Throwable $e) {
			Log::error($e);
			$response['messages']['errors'] = [$e->getMessage()];
			return response()->json($response, Response::HTTP_INTERNAL_SERVER_ERROR);
		}
	}
	public static function notifyUserPasswordChange($data)
	{
		Log::info('WebSocketClientHelper::notifyUserPasswordChange()');
		try {
			$response = [];
			$url = env('WEB_SOCKET_URL_USER_PASSWORD_CHANGE');
			Log::debug($url);
			// return json_encode($data);
			$encodedData = json_encode($data);
			Log::info($encodedData);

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
			$result = curl_exec($ch);
			Log::info();
			if ($result === FALSE) {
				Log::info(curl_error($ch));
				return $response['messages']['errors'] = [curl_error($ch)];
			}
			// Close connection
			curl_close($ch);
			// FCM response
			Log::info($result);
			return $result;
		} catch (Throwable $e) {
			Log::error($e);
			$response['messages']['errors'] = [$e->getMessage()];
			return response()->json($response, Response::HTTP_INTERNAL_SERVER_ERROR);
		}
	}

	public static function notifyUserPing($data)
	{
		Log::info('WebSocketClientHelper::notifyUserPing()');
		try {
			$response = [];
			$url = env('WEB_SOCKET_URL_PING_ALERT');
			Log::debug($url);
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
			$result = curl_exec($ch);
			if ($result === FALSE) {
				Log::info(curl_error($ch));
				return $response['messages']['errors'] = [curl_error($ch)];
			}
			// Close connection
			curl_close($ch);
			// FCM response
			Log::info($result);
			return $result;
		} catch (Throwable $e) {
			Log::error($e);
			$response['messages']['errors'] = [$e->getMessage()];
			return response()->json($response, Response::HTTP_INTERNAL_SERVER_ERROR);
		}
	}

	/* 
	public static function notifyDispatchedVehicleCreate($data)
	{
		Log::info('WebSocketClientHelper::notifyDispatchedVehicleCreate()');
		try {
			$response = [];
			$url = env('WEB_SOCKET_URL_USER_DISPATCHED_VEHICLE_CREATE');
			Log::debug($url);
			// return json_encode($data);
			$encodedData = json_encode($data);
			Log::info($data);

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
			$result = curl_exec($ch);
			if ($result === FALSE) {
				Log::info(curl_error($ch));
				return $response['messages']['errors'] = [curl_error($ch)];
			}
			// Close connection
			curl_close($ch);
			// FCM response
			Log::info($result);
			return $result;
		} catch (Throwable $e) {
			Log::error($e);
			$response['messages']['errors'] = [$e->getMessage()];
			return response()->json($response, Response::HTTP_INTERNAL_SERVER_ERROR);
		}
	} 
	*/
	public static function notifyDispatchedVehicleAcknowledge($data)
	{
		Log::info('WebSocketClientHelper::notifyDispatchedVehicleAcknowledge()');
		try {
			$response = [];
			$url = env('WEB_SOCKET_URL_USER_DISPATCHED_VEHICLE_ACKNOWLEDGED');
			Log::debug($url);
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
			$result = curl_exec($ch);
			if ($result === FALSE) {
				Log::info(curl_error($ch));
				return $response['messages']['errors'] = [curl_error($ch)];
			}
			// Close connection
			curl_close($ch);
			// FCM response
			Log::info($result);
			return $result;
		} catch (Throwable $e) {
			Log::error($e);
			$response['messages']['errors'] = [$e->getMessage()];
			return response()->json($response, Response::HTTP_INTERNAL_SERVER_ERROR);
		}
	}

	public static function notifyUserPingAcknowledged($data)
	{
		Log::info('WebSocketClientHelper::notifyUserPingAcknowledged()');
		try {
			$response = [];
			$url = env('WEB_SOCKET_URL_USER_PING_ACKNOWLEDGED');
			Log::debug($url);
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
			$result = curl_exec($ch);
			if ($result === FALSE) {
				Log::info(curl_error($ch));
				return $response['messages']['errors'] = [curl_error($ch)];
			}
			// Close connection
			curl_close($ch);
			// FCM response
			Log::info($result);
			return $result;
		} catch (Throwable $e) {
			Log::error($e);
			$response['messages']['errors'] = [$e->getMessage()];
			return response()->json($response, Response::HTTP_INTERNAL_SERVER_ERROR);
		}
	}
}
