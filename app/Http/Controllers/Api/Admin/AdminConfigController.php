<?php

namespace App\Http\Controllers\Api\Admin;

use App\Helpers\CommonHelper;
use App\Http\Controllers\Api\BaseController;
use App\Models\AdminConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;
use Throwable;

class AdminConfigController extends BaseController
{
    static $requestParamForCreate = [
        'key',
        'value',
        'is_active',
        'section_id',
    ];
    static $requestParamForUpdate = [
        'id',
        'key',
        'value',
        'is_active',
        'section_id',
    ];
    static $validationMessagesForCreate = [
        'key.required' => 'key is required.',
        'value.required' => 'value is required.',
        'is_active.required' => 'is_active is required.',
        // 'section_id.unique' => 'section_id has already been taken.',
        // 'section_id_name.unique' => 'section_id_name has already been taken.'
    ];
    static $validationMessagesForUpdate = [
        'id.required' => 'Id is required.',
        'key.required' => 'Reference Camera ID is required.',
        'value.required' => 'name is required.',
        'is_active.required' => 'location_id is required.',
        // 'section_id.unique' => 'Reference Camera ID has already been taken.',
        // 'section_id_name.unique' => 'name has already been taken.'
    ];

    public function __construct()
    {
        parent::__construct(AdminConfig::class);
    }
    public function getValidationRulesForCreate(&$reqParams)
    {
        return [
            // 'section_id' => ['required', Rule::unique('admin_config_section', 'id')],
            'value' => 'required|string',
            'key' => 'required|string',
        ];
    }
    public function getValidationRulesForUpdate(&$reqParams)
    {
        return [
            // 'section_id' => ['required', Rule::unique('admin_config_section', 'id')->ignore($reqParams['id'], 'id')],
            'value' => 'required|string',
            'key' => 'required|string',
            'status' => 'required|string|in:active,inactive',
        ];
    }
    /**
     * update object
     *
     * @return \Illuminate\Http\Response
     */
    public function updateSetting(Request $request)
    {
        try {
            $reqParams = CommonHelper::filterEmptyValues($request->json()->all());

            if (!isset($reqParams['request']) || !is_array($reqParams['request'])) {
                return $this->sendBadRequest(['message' => 'Invalid request format. Expected an array under "request" key.']);
            }

            $responseData = [];

            foreach ($reqParams['request'] as $item) {
                if (empty($item['id'])) {
                    continue;
                }

                $model = $this->modelClass::find($item['id']);
                if (!$model) {
                    continue;
                }

                $updateData = Arr::only($item, $this->getRequestParamForUpdate());

                // Fix: dummy validator for reference argument
                $dummyValidator = null;

                if (method_exists($this, 'applyBeforeUpdate')) {
                    $this->applyBeforeUpdate($updateData, $model, $dummyValidator);
                }

                $model->update($updateData);
                $freshModel = $this->modelClass::find($item['id']);

                $responseData[] = [
                    'id' => $freshModel->id,
                    'key' => $freshModel->key ?? $item['key'] ?? null,
                    'label' => $item['label'] ?? null,
                    'section_id' => $freshModel->section_id ?? $item['section_id'] ?? null,
                    'section_id_name' => $freshModel->section_id_name ?? $item['section_id_name'] ?? null,
                    'value' => $freshModel->value ?? $item['value'] ?? null,
                    'is_active' => (bool) ($freshModel->is_active ?? $item['is_active'] ?? false),
                ];
            }

            return $this->sendOk(['data' => $responseData]);

        } catch (Throwable $e) {
            return $this->sendInternalServerError($e);
        }
    }

}
