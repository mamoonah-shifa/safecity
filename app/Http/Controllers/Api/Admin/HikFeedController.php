<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\AlertType;
use App\Enums\EventTypeId;
use App\Helpers\CommonHelper;
use App\Http\Controllers\Api\BaseController;
use App\Models\Location;
use App\Models\Vehicle;
use Exception;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class HikFeedController extends BaseController
{
    protected $request;
    public function __construct(Request $request)
    {
        $this->request = $request;
        parent::__construct(Vehicle::class);
    }

    public function croDataParse(Request $request)
    {
        try {
            $reqParams = $request->all();

            Log::info('ANPR Alert Request Received', [
                'params' => $reqParams
            ]);

            // Extract only the events field safely
            $events = $reqParams['params']['events'] ?? null;

            Log::info("Data filtered from request:" . json_encode($events, JSON_PRETTY_PRINT));
            Log::info("eventsReceived:");
            if (!$events) {
                return response()->json([
                    'success' => false,
                    'message' => 'Events data not found in the request.'
                ], 400);
            }

            // Send only filtered events to the next API
            $response = Http::post(url('/api/filtered-data-handler'), [
                'data' => $events
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Request received and forwarded successfully.',
                'forwarded_data' => $events
            ], 200);
        } catch (\Exception $e) {
            Log::error('ANPR Alert Processing Failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again later.'
            ], 500);
        }
    }

    public function filteredDataHandler()
    {
        try {
            $reqParams = $this->request->all();
            Log::info('Filtered Data Handler Called', ['received_events' => $reqParams]);
            if (!$reqParams) {
                return response()->json(['success' => false, 'message' => 'No reqParams data received.'], 400);
            }

            Log::info("Filtered reqParams: " . json_encode($reqParams, JSON_PRETTY_PRINT));

            if (empty($reqParams)) {
                return response()->json(['success' => false, 'message' => 'No data found in reqParams.'], 400);
            }
            Log::info('Creating Vehicle record with filtered reqParams', ['reqParams' => $reqParams]);

            $validator = $this->applyValidationForCreate($reqParams);

            if ($validator->fails()) {
                return $this->sendBadRequest($validator->errors());
            }

            $item = $reqParams[0] ?? null;
            $data = $this->modelClass::create($item);
            $decodedAttribute = json_decode($item['attribute'], true);
            Log::info('Decoded attribute:', $decodedAttribute);
            

            $data['camera_feed'] = $item;
            try {
                if (isset($reqParams['eventType']) && $reqParams['eventType'] == EventTypeId::ANPR_ALERT_EVENT_ID) {
                    $data['alert_type_id'] = EventTypeId::ANPR_ALERT_EVENT_ID;
                } else {
                    $data['alert_type_id'] = EventTypeId::CRIMINAL_ALERT_EVENT_ID;
                    $data['cro_feed'] = $decodedAttribute ?? null;
                }
            } catch (Exception $e) {
                Log::error($e);
            }

            try {
                $location = Location::where('reference_location_id', $decodedAttribute['cameraName'])->first();
                if (!$location)
                    return response()->json(['reference_location_id' => ['Unknown Location']], HttpResponseException::HTTP_NOT_FOUND);
            } catch (Throwable $e) {
                Log::error($e);
            }

            /* try {
                if (isset($decodedAttribute['facePicUrl']) && !empty($decodedAttribute['facePicUrl'])) {
                    // downloading the Picture from URL like http://10.0.3.65:6120/pic?E208D0120C40E801B1C7*hcs6bbc0dcd763c40ce82025/234/19694;175404324010612858328?pic*1377974343*7071*8196*E208D0120C40E801B1C7-2*1754050644
                    $imageUrl = $decodedAttribute['facePicUrl'];
                    $imageContent = file_get_contents($imageUrl);
                    if ($imageContent === false) {
                        Log::error('Failed to download image from URL: ' . $imageUrl);
                        return response()->json(['error' => 'Failed to download image from URL'], 500);
                    }
                } else {
                    $imageContent = null;
                }
            } catch (Throwable $e) {
                Log::error($e);
            } */

            try {
                if (isset($decodedAttribute['facePicUrl']) && !empty($decodedAttribute['facePicUrl'])) {
                    $imageUrl = $decodedAttribute['facePicUrl'];

                    $fileName = uniqid('face_') . '.jpg';

                    $storagePath = storage_path('app/public/violations_images');
                    // Ensure the directory exists
                    if (!file_exists($storagePath)) {
                        mkdir($storagePath, 0755, true);
                    }

                    // Full path to save the image
                    $fullImagePath = $storagePath . '/' . $fileName;

                    // Download and save the image
                    $imageContent = file_get_contents($imageUrl);
                    if ($imageContent === false) {
                        Log::error('Failed to download image from URL: ' . $imageUrl);
                        return response()->json(['error' => 'Failed to download image from URL'], 500);
                    }

                    file_put_contents($fullImagePath, $imageContent);

                    // Save to the model (relative path for later access via storage)
                    $violation->full_image_path = 'violations_images/' . $fileName;

                    // Optional: Create a URL to access the image
                    $violation->full_image_url = asset('storage/violations_images/' . $fileName); // if you want to access from frontend
                } else {
                    $violation->full_image_path = null;
                }
            } catch (Throwable $e) {
                Log::error('Image download error: ' . $e->getMessage());
                return response()->json(['error' => 'Exception occurred during image download'], 500);
            }


            $data['anpr_snapped_dt'] = $decodedAttribute['alarmTime'] ?? null;




            return response()->json([
                'success' => true,
                'message' => 'Filtered reqParams received successfully.',
                'data' => $data
            ], 200);
        } catch (\Exception $e) {
            Log::error('Filtered Data Handling Failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong while handling filtered data.'
            ], 500);
        }
    }
}
