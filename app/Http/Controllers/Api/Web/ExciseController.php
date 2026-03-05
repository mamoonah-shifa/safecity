<?php

namespace App\Http\Controllers\Api\Web;

use App\Http\Controllers\Controller;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExciseController extends Controller
{
    public function getExciseData(Request $request)
    {
        // Your logic for handling the request
        $requestData = $request->all();
        Log::info("requestData...getExciseData()");
        Log::info($requestData);
        return response()->json(['message' => 'Excise data retrieved successfully']);
    }
    public function getExciseVehicleInfo(Request $request)
    {
        try {
            // Validate input
            $request->validate([
                'regNo' => 'required|string'
            ]);

            // Call API
            $response = Http::withHeaders([
                'Accept' => 'application/json',
                'Accept-Encoding' => 'gzip',
                'Authorization' => 'Basic c2luZGhwb2xpY2U6TWQxOTZBTHAyQUY2dHlXag==',
            ])
                ->withoutVerifying()
                ->get('https://192.168.22.149:7002/GetVehicleInquiry/getVehicleInfo', [
                    'DB' => '4w',
                    'regNo' => $request->regNo
                ]);

            return response()->json([
                'data' => $response->json()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
