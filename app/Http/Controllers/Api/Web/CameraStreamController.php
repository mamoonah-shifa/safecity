<?php

namespace App\Http\Controllers\Api\Web;

use App\Helpers\Artemis;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CameraStreamController extends Controller
{
    public function getLiveStream(Request $request)
    {
        $request->validate([
            'cameraIndexCode' => 'required|string'
        ]);

        try {
            $host = env('ARTEMIS_HOST');
            $path = "/artemis/api/video/v1/cameras/previewURLs";
            $url = $host . $path;

            $appKey = env('ARTEMIS_APP_KEY');
            $appSecret = env('ARTEMIS_APP_SECRET');

            $body = [
                "cameraIndexCode" => $request->cameraIndexCode,
                "streamType" => 0,
                "protocol" => "hls",
                "transmode" => 0
            ];

            // Generate signed headers
            $headers = Artemis::sign("POST", $path, $appKey, $appSecret, $body);

            // Logging request
            Log::info("Sending request to Artemis API", [
                'url' => $url,
                'body' => $body,
                'headers' => $headers
            ]);

            $response = Http::withHeaders($headers)
                ->withOptions(["verify" => false])
                ->post($url, $body);

            $responseData = $response->json();

            // Log raw response
            Log::info("Artemis API response", [
                'status' => $response->status(),
                'body' => $responseData
            ]);

            if ($response->failed() || !isset($responseData['data']['url'])) {
                Log::warning("Artemis API returned no stream URL", [
                    'cameraIndexCode' => $request->cameraIndexCode,
                    'response' => $responseData
                ]);

                return response()->json([
                    "message" => "Stream URL not found or API failed",
                    "response" => $responseData
                ], 500);
            }

            // Successful URL
            Log::info("Stream URL fetched successfully", [
                'cameraIndexCode' => $request->cameraIndexCode,
                'stream_url' => $responseData['data']['url']
            ]);

            return response()->json([
                "cameraIndexCode" => $request->cameraIndexCode,
                "stream_url" => $responseData['data']['url']
            ]);

        } catch (\Throwable $e) {
            Log::error("Artemis Exception in getLiveStream", [
                'cameraIndexCode' => $request->cameraIndexCode ?? null,
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                "message" => "Internal server error while fetching stream",
                "error" => $e->getMessage()
            ], 500);
        }
    }
}
