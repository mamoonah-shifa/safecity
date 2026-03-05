<?php

namespace App\Http\Controllers\Api\Admin;

use App\Helpers\CommonHelper;
use App\Helpers\WebSocketClientHelper;
use App\Http\Controllers\Api\BaseController;
use App\Models\Location;
use App\Models\LookupViolationAction;
use App\Models\RptAllLocationSummeryDaily;
use App\Models\RptLocationSummeryDaily;
use App\Models\Vehicle;
use App\Models\VehicleActionMedia;
use App\Models\VehicleViolationAction;
use App\Observers\VehicleObserver;
use App\Models\UserViolationNotification;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Throwable;

class ViolationActionController extends BaseController
{
    protected $request;
    public function __construct(Request $request)
    {
        $this->request = $request;
        parent::__construct(Vehicle::class);
    }
    public function updateAction($id, Request $request)
    {
        $item = Vehicle::find($id);
        if (!$item) {
            return $this->sendBadRequest(['id' => 'Record do not exist']);
        }

        try {
            $requestParam = CommonHelper::filterEmptyValues(
                Arr::only(
                    $request->all(),
                    ['action_id', 'action_remarks', 'missed_location_ids']
                )
            );

            $validator = Validator::make($requestParam, [
                'action_id' => 'required|exists:lookup_violation_actions,id',
            ]);

            if ($validator->fails()) {
                return $this->sendBadRequest($validator->errors());
            }

            $mediaModels = [];
            if ($request->hasFile('action_media_files')) {
                $files = $request->file('action_media_files');
                $files = is_array($files) ? $files : [$files];

                $storageFolder = "vehicle/{$item->id}/action";
                foreach ($files as $file) {
                    $path = $file->store($storageFolder, 'public');

                    $mediaModels[] = VehicleActionMedia::create([
                        'violation_id' => $item->id,
                        'media_type_id' => 1,
                        'media_path' => $path,
                        'thumb_path' => $path,
                    ]);
                }
            }

            $requestParam['latest_action_remarks'] = isset($requestParam['action_remarks'])
                ? mb_convert_encoding($requestParam['action_remarks'], 'UTF-8', 'UTF-8')
                : null;

            unset($requestParam['action_remarks']);

            $user = Auth::user();
            $action = LookupViolationAction::find($requestParam['action_id']);

            $actionRecord = VehicleViolationAction::create([
                'vehicle_violation_id' => $item->id,
                'violation_action_id' => $action->id,
                'remarks' => $requestParam['latest_action_remarks'],
                'user_id' => $user->id,
                'user_name' => $user->full_name,
                'missed_location_ids' => $requestParam['missed_location_ids'] ?? [],
                'action_dt' => now(),
            ]);

            foreach ($mediaModels as $media) {
                $media->update(['violation_id' => $actionRecord->id]);
            }

            $item->update([
                'latest_action_id' => $action->id,
                'latest_action_id_name' => $action->name,
                'latest_action_remarks' => $requestParam['latest_action_remarks'],
                'latest_action_user_id' => $user->id,
                'latest_action_user_id_name' => $user->full_name,
                'latest_action_dt' => now(),
            ]);
            $user = Auth::user();
            $userViolationNotification = UserViolationNotification::where('violation_id', $item->id)
                ->where('user_id', $user->id)
                ->whereNull('action_taken_at')
                ->update([
                    'action_taken_at' => now(),
                    'action_remarks' => $requestParam['latest_action_remarks'] ?? null,
                ]);
            Log::info("userViolationNotification...updateAction()");
            Log::info($userViolationNotification);

            if (!empty($requestParam['missed_location_ids']) && is_array($requestParam['missed_location_ids'])) {
                $item->missedLocationAlert()->sync($requestParam['missed_location_ids']);
                VehicleObserver::updateMissedCount($item);
            }

            $actions = $item->actions()
                ->with('action')
                ->orderBy('id', 'asc')
                ->get()
                ->map(function ($row) {
                    return [
                        'latest_action_id' => $row->action->id ?? null,
                        'latest_action_id_name' => $row->action->name ?? null,
                        'latest_action_remarks' => $row->remarks
                            ? mb_convert_encoding($row->remarks, 'UTF-8', 'UTF-8')
                            : null,
                        'latest_action_user_id' => $row->user_id,
                        'latest_action_user_id_name' => $row->user_name,
                        'latest_action_dt' => $row->action_dt ?? $row->created_at,
                        'missed_location_ids' => $row->missed_location_ids ?? [],
                        'latest_action_medias' => VehicleActionMedia::where(
                            'violation_id',
                            $row->id
                        )->get()->map(function ($m) {
                            return [
                                'media_path' => $m->media_path,
                                'thumb_path' => $m->thumb_path,
                            ];
                        }),
                    ];
                });

            $response = [
                'id' => $item->id,
                'latest_action_id' => $item->latest_action_id,
                'latest_action_id_name' => $item->latest_action_id_name,
                'latest_action_remarks' => $item->latest_action_remarks,
                'latest_action_user_id' => $item->latest_action_user_id,
                'latest_action_user_id_name' => $item->latest_action_user_id_name,
                'latest_action_dt' => $item->latest_action_dt,
                'actions' => $actions,
            ];

            return $this->sendOk($this->cleanUtf8($response));
        } catch (\Throwable $e) {
            Log::error('updateAction failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return $this->sendInternalServerError($e);
        }
    }


    private function cleanUtf8($value)
    {
        if (is_string($value)) {
            return mb_convert_encoding($value, 'UTF-8', 'UTF-8');
        }

        if (is_array($value)) {
            return array_map([$this, 'cleanUtf8'], $value);
        }

        return $value;
    }
    public function vehicleMarkReview(Request $request)
    {
        try {
            $reqParams = CommonHelper::filterEmptyValues($request->json()->all());
            $model = $this->modelClass::find($reqParams['id']);
            if (!$model) {
                return $this->sendBadRequest(['id' => 'Record do not exist']);
            }
            $user = Auth::user();
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }
            $model->latest_reviewed_by_user_id = $user->id;
            $model->latest_reviewed_by_user_id_name = $user->full_name;
            $model->latest_reviewed_datetime = Carbon::now()->toDateTimeString();
            $model->is_reviewed = true;
            $model->save();
            return $this->sendOk($model);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }
    function addAcknowledgement($id)
    {
        try {
            $model = $this->modelClass::find($id);
            if (!$model) {
                return $this->sendBadRequest(['id' => 'Record do not exist']);
            }

            $user = Auth::user();

            $model->latest_ack_user_id       = $user->id;
            $model->latest_ack_user_id_name  = $user->full_name;
            $model->latest_ack_dt            = Carbon::now()->toDateTimeString();
            $model->save();

            $updated = UserViolationNotification::where('violation_id', $model->id)
                ->where('user_id', $user->id)
                ->whereNull('action_taken_at')
                ->update([
                    'acknowledged_at' => now(),
                    'updated_at'      => now(),
                ]);

            if ($updated === 0) {
                Log::warning("No notification found to acknowledge for violation {$model->id} and user {$user->id}");
            }

            // VehicleObserver::updateAcknowledgmentCount($model);

            return $this->sendOk($model);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }
    /**
     * Display a listing of the resource.
     * GET /api/{resource}.
     *
     * @return Response
     */
    public function count()
    {
        try {
            Log::info('API call for daily count started.', ['request_params' => request()->all()]);
            $today = Carbon::today();
            $response['rpt_location_summery_daily'] = null;
            $locationId = request()->input('filters.location_id');
            if (empty($locationId)) {
                Log::info('Querying for all locations daily summary.', ['date' => $today->format('Y-m-d')]);
                $summary = RptAllLocationSummeryDaily::where('date', $today->format('Y-m-d'))->first();
                $response['rpt_location_summery_daily'] = $summary;
            } else {
                Log::info('Querying for specific location daily summary.', ['location_id' => $locationId, 'date' => $today->format('Y-m-d')]);
                $summary = RptLocationSummeryDaily::where('location_id', $locationId)
                    ->where('date', $today->format('Y-m-d'))
                    ->first();
                $response['rpt_location_summery_daily'] = $summary;
            }
            if ($response['rpt_location_summery_daily']) {
                Log::info('Data found for the daily summary.', ['summary' => $response['rpt_location_summery_daily']]);
            } else {
                Log::warning('No data found for the daily summary.', ['date' => $today->format('Y-m-d'), 'location_id' => $locationId]);
            }
            return response()->json($response);
        } catch (ModelNotFoundException $e) {
            Log::error('Model not found exception occurred.', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json(['error' => 'Resource not found.'], 200);
        } catch (\Exception $e) {
            // Log any other unexpected exceptions.
            Log::error('An unexpected error occurred.', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            // Return a generic error response to the user.
            return response()->json(['error' => 'An internal server error occurred.'], 500);
        }
    }
}
