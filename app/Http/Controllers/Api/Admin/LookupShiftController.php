<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\BaseController;
use App\Models\LookupShift;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class LookupShiftController
 *
 * @package namespace App\Http\Controllers\Api\Admin\LookupShiftController
 */

class LookupShiftController extends BaseController
{
    static $requestParamForCreate = [
        'shift_start_time',
        'shift_end_time',
        'is_active'
    ];
    static $requestParamForUpdate = [
        'id',
        'shift_start_time',
        'shift_end_time',
        'is_active'
    ];

    static $validationMessagesForCreate = [
        'shift_start_time.required' => 'Shift start time is required.',
        'shift_end_time.required' => 'Shift end time is required.',
    ];

    static $validationMessagesForUpdate = [
        'id.required' => 'Id is required.',
        'shift_start_time.required' => 'Shift start time is required.',
        'shift_end_time.required' => 'Shift end time is required.',
    ];

    public function __construct()
    {
        parent::__construct(LookupShift::class);
    }

    public function getValidationRulesForCreate(&$reqParams)
    {
        return [
            'shift_start_time' => ['required', Rule::unique('lookup_shifts', 'shift_start_time')],
            'shift_end_time' => ['required', Rule::unique('lookup_shifts', 'shift_end_time')],
            'is_active' => 'nullable|boolean'

        ];
    }

    public function getValidationRulesForUpdate(&$reqParams)
    {
        return [
            'shift_start_time' => ['required', Rule::unique('lookup_shifts', 'shift_start_time')->ignore($reqParams['id'], 'id')],
            'shift_end_time' => ['required', Rule::unique('lookup_shifts', 'shift_end_time')->ignore($reqParams['id'], 'id')],
            'is_active' => 'nullable|boolean'

        ];
    }

    public function applyListFilter(Builder &$query, &$filters): void
    {
        if (array_key_exists('shift_start_time', $filters) && !empty($filters['shift_start_time'])) {
            $query->where('shift_start_time', 'LIKE', '%' . $filters['shift_start_time'] . '%');
        }

        if (array_key_exists('shift_end_time', $filters) && !empty($filters['shift_end_time'])) {
            $query->where('shift_end_time', 'LIKE', '%' . $filters['shift_end_time'] . '%');
        }
    }
}
