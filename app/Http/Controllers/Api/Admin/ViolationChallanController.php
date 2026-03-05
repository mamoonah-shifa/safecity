<?php

namespace App\Http\Controllers\Api\Admin;

use App\Enums\ChallanPaymentStatus;
use App\Enums\ChallanStatus;
use App\Http\Controllers\Api\BaseController;
use App\Models\LookupViolationType;
use App\Models\ViolationChallan;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ViolationChallanController extends BaseController
{
    static $requestParamForCreate = [
        'id',
        'violations',
        'full_image_path',
        'num_plate_image_path',
        'anpr_vehicle_numplate',
        'anpr_snapped_dt',
        'anpr_vehicle_manufacturer',
        'ex_cplc_status',
        'anpr_vehicle_type',
        'anpr_vehicle_color',
        'reference_location_id',
        'anpr_vehicle_speed',
        'ex_owner_name',
        'ex_chassis_number',
        'anpr_vehicle_model'
    ];

    static $validationMessagesForCreate = [
        'violations.required' => 'At least one violation is required.',
        'id.required' => 'ID is required.',
    ];

    public function __construct()
    {
        parent::__construct(ViolationChallan::class);
    }

    public function getValidationRulesForCreate(&$reqParams)
    {
        return [
            'id' => ['required', 'exists:violations,id'],
            'violations' => ['required', 'array', 'min:1'],
        ];
    }

    public function applyBeforeCreate(&$reqParams, &$model, &$validation): void
    {
        // Fetch violation record
        $violation = Vehicle::find($reqParams['id']);

        if ($violation) {
            // Extract required fields
            $reqParams['anpr_snapped_photo_path'] = $violation->anpr_snapped_photo_path;
            $reqParams['anpr_numplate_photo_path'] = $violation->anpr_numplate_photo_path;
            $reqParams['anpr_snapped_photo_path_origin'] = $violation->anpr_snapped_photo_path_origin;
            $reqParams['anpr_numplate_photo_path_origin'] = $violation->anpr_numplate_photo_path_origin;
            // $reqParams['anpr_vehicle_numplate'] = $violation->anpr_vehicle_numplate;
            $reqParams['anpr_snapped_dt'] = $violation->anpr_snapped_dt;
            $reqParams['location_id'] = $violation->location_id;
            $reqParams['reference_location_id'] = $violation->reference_location_id;
            $reqParams['anpr_vehicle_numplate'] = $violation->anpr_vehicle_numplate;
            $reqParams['vehicle_make'] = $violation->ex_manufacturer_name;
            $reqParams['ex_cplc_status'] = $violation->ex_cplc_status;
            $reqParams['anpr_vehicle_type'] = $violation->anpr_vehicle_type;
            $reqParams['anpr_vehicle_color'] = $violation->anpr_vehicle_color;
            $reqParams['reference_location_id'] = $violation->reference_location_id;
            $reqParams['anpr_vehicle_speed'] = $violation->anpr_vehicle_speed;
            $reqParams['vehicle_owner_name'] = $violation->ex_owner_name;
            $reqParams['vehicle_owner_address'] = $violation->ex_owner_address;
            $reqParams['vehicle_owner_mobile'] = $violation->ex_owner_mobile_number;
            // $reqParams['vehicle_owner_cnic'] = $violation->ex_owner_cnic;
            $reqParams['chassis_no'] = $violation->ex_chassis_number;
            $reqParams['anpr_vehicle_model'] = $violation->anpr_vehicle_model;
            $reqParams['vehicle_engine_no'] = $violation->ex_engine_number;
            // $reqParams['License'] = $violation->license_number;
            $reqParams['vehicle_id'] = $violation->id;
            $reqParams['vehicle_registration_year'] = $violation->ex_model_year;
            $reqParams['issue_date'] = now();
            // Set due_date = issue_date + 21 days
            $reqParams['due_date'] = Carbon::parse($reqParams['issue_date'])->addDays(21);
        }

        // Get detailed violations 
        if (!empty($reqParams['violations']) && is_array($reqParams['violations'])) {
            $violationDetails = LookupViolationType::whereIn('id', $reqParams['violations'])->get([
                'id',
                'name',
                'fines_amount',
                'fines_act',
            ]);
            $reqParams['violations'] = $violationDetails->toArray();
            $reqParams['violation_ids'] = $violationDetails->pluck('id')->toArray();
        }

        // Count violation items
        $reqParams['violations_count'] = count($reqParams['violations']);

        // challan stage timeline array for response
        $stageTimelines = \App\Models\ChallanStageTimeline::all(); // all stages
        $issueDate = Carbon::parse($reqParams['issue_date']);
        $timelineArray = [];

        foreach ($stageTimelines as $stageRow) {
            $startDate = $issueDate->copy();
            $endDate = null;

            switch ($stageRow->stage) {
                case 'discounted fine':
                    $endDate = $issueDate->copy()->addDays(14);
                    $timelineString = "Within 14 days (on/before " . $endDate->format('d-M-Y') . ")";
                    break;

                case 'normal fine':
                    $startDate = $issueDate->copy()->addDays(14);
                    $endDate = $issueDate->copy()->addDays(21);
                    $timelineString = $startDate->format('d-M-Y') . " to " . $endDate->format('d-M-Y');
                    break;

                case 'double fine':
                    $startDate = $issueDate->copy()->addDays(22);
                    $timelineString = "After " . $issueDate->copy()->addDays(21)->format('d-M-Y') . " (beyond 21 days)";
                    $endDate = null;
                    break;

                case 'after 3 month':
                    $startDate = $issueDate->copy()->addMonths(3);
                    $endDate = $issueDate->copy()->addMonths(6)->subDay();
                    $timelineString = $stageRow->timeline;
                    break;

                case 'after 6 month':
                    $startDate = $issueDate->copy()->addMonths(6);
                    $timelineString = $stageRow->timeline;
                    $endDate = null;
                    break;

                default:
                    $timelineString = $stageRow->timeline;
                    $endDate = null;
                    break;
            }

            $timelineArray[] = [
                'stage' => $stageRow->stage,
                'timeline' => $timelineString,
                'fine_amount' => $stageRow->fine_amount,
                'consequences' => $stageRow->consequences,
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => $endDate?->format('Y-m-d'),
            ];
        }

        // Set final array in request params for response
        $reqParams['challan_stage_info'] = $timelineArray;


        // Generate challan number
        $reqParams['challan_number'] = $this->generateChallanNumber();
    }


    public function applyAfterCreate(&$reqParams, &$model, &$validation): void
    {
        Log::info('Testing logging2...');
        // Sync violations with pivot table
        if (!empty($reqParams['violation_ids']) && is_array($reqParams['violation_ids'])) {
            $model->violations()->sync($reqParams['violation_ids']);
            Log::info('Synced violation IDs:', ['ids' => $reqParams['violation_ids']]);
        }
        Log::info('Challan created with ID:', ['challan_id' => $model->id]);
        if (!empty($reqParams['vehicle_id'])) {
            $vehicle = Vehicle::find($reqParams['vehicle_id']);
            if ($vehicle) {
                $vehicle->update(['challan_status' => ChallanStatus::ISSUED]);
            }
        }
    }

    private function generateChallanNumber()
    {
        do {
            $date = now()->format('Ymd');      // 20260114
            $time = now()->format('His');        // 123120
            $random = rand(1000, 9999);          // 9129

            $challanNumber = "CH-{$date}-{$time}-{$random}";
        } while (
            ViolationChallan::where('challan_number', $challanNumber)->exists()
        );

        return $challanNumber;
    }


    public function applyListFilter(Builder &$query, &$filters): void
    {
        /**
         * Searchable fields (LIKE)
         */
        $likeFields = [
            'challan_number',       // partial challan number
            'anpr_vehicle_numplate',    // partial number plate
            'chasis_no',            // partial chassis no
            'vehicle_owner_cnic',
            'anpr_vehicle_type'
        ];

        foreach ($likeFields as $field) {
            if (!empty($filters[$field])) {
                $query->where($field, 'LIKE', '%' . $filters[$field] . '%');
            }
        }

        /**
         * Exact match fields
         */
        $exactFields = [
            'vehicle_id',
            'challan_status'
        ];

        foreach ($exactFields as $field) {
            if (!empty($filters[$field]) && strtolower($filters[$field]) !== 'all') {
                $query->where($field, $filters[$field]);
            }
        }

        /**
         * Issue Date Range Filtering
         */
        $from = $filters['anpr_snapped_dt_from'] ?? null;
        $to   = $filters['anpr_snapped_dt_to'] ?? null;

        if ($from && $to) {
            $query->whereBetween('issue_date', [
                Carbon::parse($from)->startOfDay(),
                Carbon::parse($to)->endOfDay()
            ]);
        } elseif ($from) {
            $query->where('issue_date', '>=', Carbon::parse($from)->startOfDay());
        } elseif ($to) {
            $query->where('issue_date', '<=', Carbon::parse($to)->endOfDay());
        }

        /**
         * Violation Type Filtering (Relation-based)
         */
       /*  if (!empty($filters['anpr_vehicle_type'])) {
            $query->whereHas('violations', function ($q) use ($filters) {
                $q->where('name', $filters['anpr_vehicle_type']);
            });
        } */

        /**
         * Sorting
         */
        if (!empty(request('sort_by')) && is_array(request('sort_by'))) {
            foreach (request('sort_by') as $sort) {
                $field = $sort['field'] ?? null;
                $order = $sort['order'] ?? 'asc';

                if ($field && in_array(strtolower($order), ['asc', 'desc'])) {
                    $query->orderBy($field, $order);
                }
            }
        } else {
            // Default sorting
            $query->orderBy('id', 'desc');
        }
        Log::debug('Generated SQL Query for violation challan filters:', [
            'query' => $query->toSql(),
            'bindings' => $query->getBindings(),
            'actual_query' => vsprintf(str_replace('?', "'%s'", $query->toSql()), $query->getBindings())
        ]);
    }
}
