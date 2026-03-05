<?php

namespace App\Http\Controllers\Api\Web;

use App\Helpers\CommonHelper;
use App\Helpers\WebSocketClientHelper;
use App\Http\Controllers\Api\BaseController;
use App\Models\IncidentReport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Throwable;

class IncidentReportController extends BaseController
{
    static $requestParamForCreate = [
        'incident_number',
        'incident_title',
        'incident_description',
        'incident_datetime',
        'reported_at',
        'latitude',
        'longitude',
        'address_description',
        'nearest_landmark',
        'reported_by_user_id',
        'is_anonymous',
        'reporter_full_name',
        'reporter_dial_code',
        'reporter_contact_number',
        'reporter_gender',
        'reporter_age',
        'reporter_height',
        'source',
        'media_path',
        'incident_status',
        'severity',
        'priority',
        'is_duplicate',
        'duplicate_of_incident_id',
        'is_false_report',
        'created_at',
        'updated_at',
    ];
    static $requestParamForUpdate = [
        'id',
        'incident_number',
        'incident_title',
        'incident_description',
        'incident_datetime',
        'reported_at',
        'latitude',
        'longitude',
        'address_description',
        'nearest_landmark',
        'reported_by_user_id',
        'is_anonymous',
        'reporter_full_name',
        'reporter_dial_code',
        'reporter_contact_number',
        'reporter_gender',
        'reporter_age',
        'reporter_height',
        'source',
        'media_path',
        'created_at',
        'updated_at',
    ];
    static $validationMessagesForCreate = [
        'incident_description.required' => 'incident_description is required.',
        'reporter_full_name.required' => 'reporter_full_name is required.',
        'incident_datetime.required' => 'incident_datetime is required.',
        'address_description.required' => 'address_description is required.',
        'reporter_dial_code.required' => 'reporter_dial_code is required.',
        'reporter_contact_number.required' => 'reporter_contact_number is required.',
    ];
    static $validationMessagesForUpdate = [
        'id.required' => 'Id is required.',
        'incident_description.required' => 'incident_description is required.',
        'reporter_full_name.required' => 'reporter_full_name is required.',
        'incident_datetime.required' => 'incident_datetime is required.',
        'address_description.required' => 'address_description is required.',
        'reporter_dial_code.required' => 'reporter_dial_code is required.',
        'reporter_contact_number.required' => 'reporter_contact_number is required.',
    ];
    public function __construct()
    {
        parent::__construct(IncidentReport::class);
    }
    public function getValidationRulesForCreate(&$reqParams)
    {
        $rules = [
            'incident_description' => 'required|string',
            'incident_datetime' => 'required|date',
            'address_description' => 'required|string',
            'media_path' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov|max:10240',
            'incident_status' => 'nullable|in:reported,verified,dispatched,in_progress,resolved,closed',
            'severity' => 'nullable|in:low,medium,high,critical',
            'priority' => 'nullable|in:low,normal,high,urgent',
            'is_duplicate' => 'nullable|boolean',
            'duplicate_of_incident_id' => 'nullable|exists:incident_reports,id',
            'is_false_report' => 'nullable|boolean',
        ];

        if (isset($reqParams['reported_by_user_id'])) {
            $reqParams['is_anonymous'] = false;
        } else {
            $reqParams['is_anonymous'] = true;
        }

        if ($reqParams['is_anonymous'] === false) {
            $rules['reporter_full_name'] = 'nullable|string';
            $rules['reporter_dial_code'] = 'nullable|string';
            $rules['reporter_contact_number'] = 'nullable|string';
        }

        if ($reqParams['is_anonymous'] === true) {
            $rules['reporter_full_name'] = 'required|string';
            $rules['reporter_dial_code'] = 'required|string';
            $rules['reporter_contact_number'] = 'required|string';
        }

        return $rules;
    }
    public function getValidationRulesForUpdate(&$reqParams)
    {
        return [
            'incident_description' => 'required|string',
            'reporter_full_name' => 'required|string',
            'incident_datetime' => 'required|date',
            'address_description' => 'required|string',
            'reporter_dial_code' => 'required|string',
            'reporter_contact_number' => 'required|string',
            'media_path' => 'nullable|file|mimes:jpg,jpeg,png,mp4,mov|max:10240',
        ];
    }
    public function applyBeforeCreate(&$reqParams, &$model, &$validation): void
    {
        Log::info('Applying before create logic for incident report');
        if (empty($reqParams['reported_at'])) {
            $reqParams['reported_at'] = now();
        }
        if (empty($reqParams['source'])) {
            $reqParams['source'] = 'citizen_app';
        }
        if (empty($reqParams['incident_number'])) {
            $reqParams['incident_number'] = $this->generateIncidentNumber();
        }

        if (empty($reqParams['incident_status'])) {
            $reqParams['incident_status'] = 'reported';
        }

        if (empty($reqParams['severity'])) {
            $reqParams['severity'] = 'medium';
        }

        if (empty($reqParams['priority'])) {
            $reqParams['priority'] = 'normal';
        }

        $reqParams['is_duplicate'] = $reqParams['is_duplicate'] ?? false;
        $reqParams['is_false_report'] = $reqParams['is_false_report'] ?? false;

        //login user case
        if (!empty($reqParams['reported_by_user_id'])) {
            $reqParams['guest_token'] = null;
        }
        //guest user case
        else {
            if (empty($reqParams['guest_token'])) {
                $reqParams['guest_token'] = (string) str::uuid();
            }
        }

        if (
            isset($reqParams['is_anonymous']) &&
            filter_var($reqParams['is_anonymous'], FILTER_VALIDATE_BOOLEAN) === false &&
            !empty($reqParams['reported_by_user_id'])
        ) {
            $user = User::find($reqParams['reported_by_user_id']);
            if ($user) {
                $reqParams['reporter_full_name'] = $user->full_name;
                $reqParams['reporter_dial_code'] = $user->dial_code ?? '+92';
                $reqParams['reporter_contact_number'] = $user->mobile_number;
            }
        }
    }
    public function applyAfterCreate(&$reqParams, &$model, &$validation): void
    {
        if (request()->hasFile('media_path')) {
            Log::info('Uploading media file after incident creation');
            $storageFolder = "incident_reports/{$model->id}";
            Storage::makeDirectory($storageFolder);
            $path = request()->file('media_path')->store($storageFolder, 'public');
            $model->update([
                'media_path' => $path
            ]);
            Log::info("Media uploaded successfully at {$path}");
        }
        Log::info("applyAfterCreate completed for incident report");
        Log::info($model);
        $this->notifyIncidentClients($model);
    }
    private function generateIncidentNumber(): string
    {
        $year = now()->year;
        $lastIncident = IncidentReport::where('incident_number', 'like', "INC-{$year}-%")->orderBy('id', 'desc')->first();
        if ($lastIncident) {
            $lastNumber = (int) substr($lastIncident->incident_number, -6);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }
        $sequence = str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
        return "INC-{$year}-{$sequence}";
    }
    /**
     * create object
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        try {
            Log::info('Creating new incident report');
            $reqParams = CommonHelper::filterEmptyValues($request->all());
            Log::info('Filtered request parameters');
            Log::info($reqParams);
            $reqParams = Arr::only($reqParams, $this->getRequestParamForCreate());
            Log::info('Request params after Arr::only');
            Log::info($reqParams);
            $validator = $this->applyValidationForCreate($reqParams);
            if ($validator->fails()) {
                return $this->sendBadRequest($validator->errors());
            }
            $model = null;
            $this->applyBeforeCreate($reqParams, $model, $validator);
            $model = $this->modelClass::create($reqParams);
            $this->applyAfterCreate($reqParams, $model, $validator);
            $response[self::getModelClassSnakeCase($model)] = $model;
            Log::info('Incident report created successfully', [
                'incident_id' => $model->id
            ]);
            Log::info("Final response");
            Log::info($response);
            return $this->sendOk($response);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }
    public function verify(Request $request, $incidentId)
    {
        try {
            $incident = IncidentReport::findOrFail($incidentId);

            $data = $request->validate([
                'location_verified' => 'required|boolean',
                'reporter_verified' => 'required|boolean',
                'verification_notes' => 'nullable|string',
                'is_duplicate' => 'nullable|boolean',
                'duplicate_of_incident_id' => 'nullable|exists:incident_reports,id',
                'is_false_report' => 'nullable|boolean',
            ]);

            $incident->update([
                'incident_status' => 'verified',
                'location_verified' => $data['location_verified'],
                'reporter_verified' => $data['reporter_verified'],
                'verification_notes' => $data['verification_notes'] ?? null,
                'is_duplicate' => $data['is_duplicate'] ?? false,
                'duplicate_of_incident_id' => $data['duplicate_of_incident_id'] ?? null,
                'is_false_report' => $data['is_false_report'] ?? false,
                'verified_by_user_id' => auth()->id(),
                'location_verified_at' => now(),
                'reporter_verified_at' => now(),
            ]);

            // 🔔 SOCKET PAYLOAD (same style as incident creation)
            $payload = [
                'alert_type' => 'INCIDENT_VERIFIED',
                'incident' => [
                    'id' => $incident->id,
                    'incident_number' => $incident->incident_number,
                    'title' => $incident->incident_title,
                    'description' => $incident->incident_description,
                    'incident_datetime' => $incident->incident_datetime,
                    'reported_at' => $incident->reported_at,
                    'status' => $incident->incident_status,
                    'is_anonymous' => $incident->is_anonymous,
                    'media_url' => $incident->media_url,
                    'latitude' => $incident->latitude,
                    'longitude' => $incident->longitude,
                ],
                'location' => [
                    'latitude' => $incident->latitude,
                    'longitude' => $incident->longitude,
                    'address' => $incident->address_description,
                    'landmark' => $incident->nearest_landmark,
                    'verified' => $incident->location_verified,
                ],
                'reporter' => $incident->is_anonymous ? null : [
                    'name' => $incident->reporter_full_name,
                    'dial_code' => $incident->reporter_dial_code,
                    'contact' => $incident->reporter_contact_number,
                    'gender' => $incident->reporter_gender,
                    'age' => $incident->reporter_age,
                    'verified' => $incident->reporter_verified,
                ],
                'verification' => [
                    'notes' => $incident->verification_notes,
                    'is_duplicate' => $incident->is_duplicate,
                    'duplicate_of_incident_id' => $incident->duplicate_of_incident_id,
                    'is_false_report' => $incident->is_false_report,
                    'verified_by' => auth()->user()->full_name,
                    'verified_at' => $incident->location_verified_at,
                ],
                'created_at' => $incident->created_at,
                'updated_at' => $incident->updated_at,
            ];

            WebSocketClientHelper::notifyIncidentAlert($payload);

            Log::info('Incident verification WebSocket alert sent', [
                'incident_id' => $incident->id
            ]);

            return $this->sendOk(['incident' => $incident]);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }


    private function notifyIncidentClients(IncidentReport $incident): void
    {
        Log::info('Preparing Incident WebSocket payload', [
            'incident_id' => $incident->id
        ]);

        $payload = [
            'alert_type' => 'INCIDENT',
            'auto_show_detail' => true,

            'location' => [
                'latitude' => $incident->latitude,
                'longitude' => $incident->longitude,
                'address' => $incident->address_description,
                'landmark' => $incident->nearest_landmark,
            ],

            'incident' => [
                'id' => $incident->id,
                'incident_number' => $incident->incident_number,
                'incident_title' => $incident->incident_title,
                'title' => $incident->incident_title,
                'description' => $incident->incident_description,
                'incident_datetime' => $incident->incident_datetime,
                'reported_at' => $incident->reported_at,
                'incident_status' => $incident->incident_status,
                'severity' => $incident->severity,
                'priority' => $incident->priority,
                'source' => $incident->source,
                'is_anonymous' => $incident->is_anonymous,
                'latitude' => $incident->latitude,
                'longitude' => $incident->longitude,
                'media_url' => $incident->media_url,
            ],

            // Reporter
            'reporter' => $incident->is_anonymous ? null : [
                'name' => $incident->reporter_full_name,
                'dial_code' => $incident->reporter_dial_code,
                'contact' => $incident->reporter_contact_number,
                'gender' => $incident->reporter_gender,
                'age' => $incident->reporter_age,
            ],

            // Meta
            'created_at' => $incident->created_at,
        ];

        WebSocketClientHelper::notifyIncidentAlert($payload);

        Log::info('Incident WebSocket alert sent', [
            'incident_id' => $incident->id
        ]);
    }

    // public function find(Request $request, $reported_by_user_id = null)
    // {
    //     try {
    //         $response = [];

    //         $query = $this->modelClass::query();
    //         if (auth()->user()) {
    //             $userId = auth()->id(); // ya auth()->user()->id
    //             $query->where('reported_by_user_id', $userId);
    //         } 
    //         else {
    //             $guestToken = $request->header('X-GUEST-TOKEN')
    //                 ?? $request->get('guest_token');

    //             if (empty($guestToken)) {
    //                 return $this->sendBadRequest([
    //                     'guest_token' => 'Guest token is required'
    //                 ]);
    //             }
    //             $query->where('guest_token', $guestToken);
    //         }


    //         $query = $this->applyFindFilterBeforeReturn($request, $reported_by_user_id, $query);
    //         $response[self::getModelClassSnakeCase($query)] = $query;   
    //         return $this->sendOk($response);
    //     } catch (Throwable $e) {
    //         Log::error($e);
    //         return $this->sendInternalServerError($e);
    //     }
    // }

    public function myReport(Request $request)
    {
        try {
            $query = $this->modelClass::query();

            //Check if request_user_id is provided
            $requestUserId = $request->query('request_user_id');
            $guestToken = $request->query('guest_token');

            if (!empty($requestUserId)) {
                // Logged-in user case
                $query->where('reported_by_user_id', $requestUserId);
            } elseif (!empty($guestToken)) {
                // Guest user case
                $query->where('guest_token', $guestToken);
            } else {
                return $this->sendOk([
                    'incident_reports' => [
                        'current_page' => 1,
                        'data' => [],
                        'per_page' => 500,
                        'total' => 0,
                    ]
                ]);
            }

            // Fetch paginated results
            $incidents = $query->orderBy('id', 'desc')->paginate(500);

            // Return structured response like myreport
            return $this->sendOk([
                'incident_reports' => $incidents
            ]);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }
}
