<?php

namespace App\Http\Controllers\Api;

use App\Helpers\CommonHelper;
use App\Http\Controllers\Controller as Controller;
use Arr;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\Response;
use Log;
use Throwable;
use Validator;

class BaseController extends Controller
{
    public static $MAX_PAGE_SIZE = 500;

    protected $modelClass;

    static $validationMessagesForCreate = null;

    static $validationMessagesForUpdate = null;

    static $requestParamForCreate = null;
    static $requestParamForUpdate = null;



    public function __construct(string $modelClass)
    {
        $this->modelClass = $modelClass;
    }

    protected function sendOk($data, $message = 'OK', $status = 200)
    {
        $cleanData = $this->cleanForJson($data);
        return response()->json(
            $cleanData,
            $status,
            [],
            JSON_INVALID_UTF8_IGNORE | JSON_PARTIAL_OUTPUT_ON_ERROR
        );
    }

    private function cleanForJson($data)
    {
        if (is_array($data) || is_object($data)) {
            $array = json_decode(json_encode($data, JSON_INVALID_UTF8_IGNORE), true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return ['error' => 'Data contains invalid characters', 'original' => $data];
            }
            return $array;
        }
        return $data;
    }


    /**
     * return bad request response.
     *
     * @return \Illuminate\Http\Response
     */
    public function sendBadRequest($responseData = [])
    {
        $response = [];

        if (!empty($responseData)) {
            $response['errors'] = $responseData;
        }

        return response()->json($response, Response::HTTP_BAD_REQUEST);
    }


    /**
     * return error response.
     *
     * @return \Illuminate\Http\Response
     */
    public function sendInternalServerError(Throwable $e)
    {
        Log::error($e);

        $response['messages']['errors']['general'] = [$e->getMessage()];

        return response()->json($response, Response::HTTP_INTERNAL_SERVER_ERROR);
    }

    /**
     * build response.
     *
     * @return array
     */
    public function buildQueryResponse(Builder &$query, Request &$request, array &$select, int $page_number, int $page_size, array &$sort_by): Collection
    {
        foreach ($sort_by as $key => $sort) {
            $query = $query->orderBy(
                $sort['field'],
                $sort['order']
            );
        }

        return collect(['request_param' => array_filter($request->all()), 'query' => $query->toSql()])
            ->merge($query->paginate($page_size, $select, 'page', page: $page_number));
    }

    public static function getRequestParamForCreate()
    {
        return static::$requestParamForCreate;
    }

    public static function getRequestParamForUpdate()
    {
        return static::$requestParamForUpdate;
    }


    public static function getValidationMessagesForCreate()
    {
        return static::$validationMessagesForCreate;
    }

    public static function getValidationMessagesForUpdate()
    {
        return static::$validationMessagesForUpdate;
    }


    /**
     * return object
     *
     * @return \Illuminate\Http\Response
     */
    public function find(Request $request, $id)
    {
        try {
            $response = [];

            $model = $this->modelClass::find($id);
            if (!$model) {
                return $this->sendBadRequest(['id' => 'Record do not exist']);
            }

            $model = $this->applyFindFilterBeforeReturn($request, $id, $model);
            $response[self::getModelClassSnakeCase($model)] = $model;
            return $this->sendOk($response);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }

    /**
     * create object
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        try {

            $reqParams = CommonHelper::filterEmptyValues($request->json()->all());
            $reqParams = Arr::only($reqParams, $this->getRequestParamForCreate());


            /*
            // why we need of below code 
            // Normalize status field
            if (array_key_exists('status', $reqParams)) {
                $reqParams['status'] = filter_var($reqParams['status'], FILTER_VALIDATE_BOOLEAN) ? 'active' : 'inactive';
            }
            */

            $validator = $this->applyValidationForCreate($reqParams);
            if ($validator->fails()) {
                return $this->sendBadRequest($validator->errors());
            }

            $this->applyBeforeCreate($reqParams, $model, $validator);
            $model = $this->modelClass::create($reqParams);
            $this->applyAfterCreate($reqParams, $model, $validator);
            // send response
            $response = [];
            $response[self::getModelClassSnakeCase($model)] = $model;

            return $this->sendOk($response);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }


    /**
     * update object
     *
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        try {

            $reqParams = CommonHelper::filterEmptyValues($request->json()->all());
            $reqParams = Arr::only($reqParams, $this->getRequestParamForUpdate());

            /*
            // why we need of below code 
            // normalize status field
            if (array_key_exists('status', $reqParams)) {
                $reqParams['status'] = filter_var($reqParams['status'], FILTER_VALIDATE_BOOLEAN) ? 'active' : 'inactive';
            }
            */

            $validator = $this->applyValidationForUpdate($reqParams);
            if ($validator->fails()) {
                return $this->sendBadRequest($validator->errors());
            }

            $model = $this->modelClass::find($reqParams['id']);

            // check user exist
            if (!$model) {
                return $this->sendBadRequest(['id' => 'Record do not exist']);
            }

            $this->applyBeforeUpdate($reqParams, $model, $validator);
            $model->update($reqParams);

            // send response
            $response = [];
            $response[self::getModelClassSnakeCase($model)] = $model;
            return $this->sendOk($response);
        } catch (Throwable $e) {
            return $this->sendInternalServerError($e);
        }
    }

    /**
     * Delete a single record
     * 
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id)
    {
        try {
            $model = $this->modelClass::find($id);

            if (!$model) {
                return $this->sendBadRequest(['id' => 'Record does not exist']);
            }

            $this->applyBeforeDelete($model);
            $model->delete();
            $this->applyAfterDelete($model);

            $response = [
                'message' => 'Record deleted successfully',
                self::getModelClassSnakeCase($model) => $model
            ];

            return $this->sendOk($response);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
    }



    /**
     * store user list by store owner
     *
     * @return \Illuminate\Http\Response
     */
    public function list(Request $request)
    {
        try {
            $page = 1;
            $page_size = 500;
            $filters = [];

            $select = ['id'];
            $sort_by = [['field' => 'id', 'order' => 'desc']];

            extract(CommonHelper::filterEmptyValues($request->all()));

            if ($page_size < 0 || $page_size > BaseController::$MAX_PAGE_SIZE) {
                $page_size = BaseController::$MAX_PAGE_SIZE;
            }

            // build query
            $query = $this->modelClass::query();
            $this->applyListFilter($query, $filters);

            $response = $this->buildQueryResponse($query, $request, $select, $page, $page_size, $sort_by);
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendInternalServerError($e);
        }
        return $this->sendOk($response);
    }

    public function applyFindFilterBeforeReturn(&$reqParams, &$id, &$model)
    {
        return $model;
    }

    public function applyBeforeCreate(&$reqParams, &$model, &$validation): void {}

    public function applyBeforeUpdate(&$reqParams, &$model, &$validation): void {}

    public function applyBeforeDelete(&$model): void {}


    public function applyAfterCreate(&$reqParams, &$model, &$validation): void {}

    public function applyAfterDelete(&$model): void {}

    public function applyListFilter(Builder &$query, &$filters): void {}

    public function applyValidationForCreate(&$reqParams)
    {
        return Validator::make($reqParams, $this->getValidationRulesForCreate($reqParams), $this->getValidationMessagesForCreate());
    }

    public function applyValidationForUpdate(&$reqParams)
    {
        return Validator::make($reqParams, $this->getValidationRulesForUpdate($reqParams), $this->getValidationMessagesForUpdate());
    }

    public static function getModelClassSnakeCase(&$object): string
    {
        return strtolower(self::camelToSnake(basename(str_replace('\\', '/', get_class($object)))));
    }

    public static function camelToSnake($input)
    {
        // Replace capital letters with underscore followed by lowercase version
        $pattern = '/([a-z])([A-Z])/';
        $replacement = '$1_$2';
        $snake = preg_replace($pattern, $replacement, $input);
        return strtolower($snake);
    }
}
