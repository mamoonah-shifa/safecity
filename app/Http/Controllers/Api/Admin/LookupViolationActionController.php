<?php

namespace App\Http\Controllers\Api\Admin;

use App\Helpers\CommonHelper;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\BaseController;
use App\Models\LookupViolationAction;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\Rule;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Log;

class LookupViolationActionController extends BaseController
{

    static $requestParamForCreate = [
        'name',
        'violation_detail',
        'remark_mandatory',
        'photo_mandatory'
    ];

    static $requestParamForUpdate = [
        'id',
        'name',
        'violation_detail',
        'remark_mandatory',
        'photo_mandatory'
    ];

    static $validationMessagesForCreate = [
        'name.required' => 'The violation action name is required.',
        'name.unique' => 'This violation action already exists.'
    ];

    static $validationMessagesForUpdate = [
        'id.required' => 'ID is required for update.',
        'name.required' => 'The violation action name is required.'
    ];
    public function __construct()
    {
        parent::__construct(LookupViolationAction::class);
    }

    public function getValidationRulesForCreate(&$reqParams)
    {
        return [
            'name' => ['required', Rule::unique('lookup_violation_actions', 'name')],
            'violation_detail' => ['nullable', 'string'],
            'remark_mandatory' => ['nullable', 'boolean'],
            'photo_mandatory' => ['nullable', 'boolean']
        ];
    }

    public function getValidationRulesForUpdate(&$reqParams)
    {
        return [
            'id' => ['required', 'exists:lookup_violation_actions,id'],
            // 'name' => ['required', Rule::unique('lookup_violation_actions', 'name')->ignore($reqParams['id'])],
            'violation_detail' => ['nullable', 'string'],
            'remark_mandatory' => ['nullable', 'boolean'],
            'photo_mandatory' => ['nullable', 'boolean']
        ];
    }
    

    public function index(Request $request)
    {
        try {
            $per_page = 500;
            $select = ['*'];
            $sort_by = [['field' => 'id', 'order' => 'asc']];

            $per_page = $per_page > 500 ? 500 : $per_page;

            $requestData = CommonHelper::filterEmptyValues($request->all());
            extract($requestData);

            $query = $this->modelClass::query();

            foreach ($sort_by as $sort) {
                $query->orderBy($sort['field'], $sort['order']);
            }

            $response = collect(['request_param' => array_filter($request->all())])
                ->merge($query->paginate($per_page, $select));

            $response['version_number'] = 'v1.0';

            return response()->json($response);
        } catch (ModelNotFoundException $e) {
            return $this->errorNotFound();
        }
    }

    public function destroy($id)
    {
        try {
            $item = $this->modelClass::findOrFail($id);
            $item->delete();

            return $this->respondWithArray(['message' => 'Deleted']);
        } catch (ModelNotFoundException $e) {
            return $this->errorNotFound();
        }
    }

}
