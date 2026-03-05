<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\BaseController;
use App\Models\LookupPosting;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\Builder;

/**
 * Class LookupPostingController
 *
 * @package namespace App\Http\Controllers\Api\Admin\LookupPostingController
 */

class LookupPostingController extends BaseController
{
    static $requestParamForCreate = [
        'name',
        'is_active'
    ];
    static $requestParamForUpdate = [
        'id',
        'name',
        'is_active'
    ];

    static $validationMessagesForCreate = [
        'name.required' => 'Posting name is required.',
    ];

    static $validationMessagesForUpdate = [
        'id.required' => 'Id is required.',
        'name.required' => 'Posting name is required.',
    ];

    public function __construct()
    {
        parent::__construct(LookupPosting::class);
    }

    public function getValidationRulesForCreate(&$reqParams)
    {
        return [
            'name' => ['required', Rule::unique('lookup_postings', 'name')],
            'is_active' => 'nullable|boolean'

        ];
    }

    public function getValidationRulesForUpdate(&$reqParams)
    {
        return [
            'name' => ['required', Rule::unique('lookup_postings', 'name')->ignore($reqParams['id'], 'id')],
            'is_active' => 'nullable|boolean'

        ];
    }

    public function applyListFilter(Builder &$query, &$filters): void
    {
        $filterParams = $filters['filter'] ?? request()->input('filter', []);

        if (!empty($filterParams['name'])) {
            $query->where('name', 'LIKE', '%' . $filterParams['name'] . '%');
        }

        if (isset($filterParams['is_active']) && $filterParams['is_active'] !== '') {
            $isActive = (int)$filterParams['is_active'];
            if (in_array($isActive, [0, 1], true)) {
                $query->where('is_active', $isActive);
            }
        }
    }
}
