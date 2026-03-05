<?php

namespace App\Http\Controllers\Api\Common;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use App\Models\LookupCity;
use App\Helpers\CommonHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class LookupCityController extends BaseController
{
    /**
     * create object.
     *
     * @param  Illuminate\Http\Request $request
     * @return Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $response = [];
        $reqParams = $request->json()->all();

        // validate request
        $validationRules = [
            'country_id' => 'required',
            'state_id' => 'required',
            'name' => 'required',
        ];

        $validationMessages = [
            'country_id.required' => 'Country Id is required.',
            'state_id.required' => 'State Id is required.',
            'name.required' => 'Name is required.',
        ];

        $validator = Validator::make(
            $reqParams,
            $validationRules,
            $validationMessages
        );
        if ($validator->fails()) {
            $response['messages'] = $validator->errors();
            return $this->sendBadRequest($validator->errors());
        }

        // create record
        try {
            $model = new LookupCity($reqParams);
            $model->save();
            return $this->sendOk($response);

        } catch (Throwable $e) {
            return $this->sendInternalServerError($e);
        }
    }

    /**
     * update object.
     *
     * @param  Illuminate\Http\Request $request
     * @return Illuminate\Http\Response
     */
    public function update(Request $request)
    {
        $response = [];
        $reqParams = $request->json()->all();

        $validationRules = [
            'country_id' => 'required',
            'state_id' => 'required',
            'name' => 'required',
        ];

        $validationMessages = [
            'country_id.required' => 'Country Id is required.',
            'state_id.required' => 'State Id is required.',
            'name.required' => 'Name is required.',
        ];

        $validator = Validator::make($reqParams, $validationRules, $validationMessages);
        if ($validator->fails()) {
            $response['messages'] = $validator->errors();
            return $this->sendBadRequest($validator->errors());
        }

        // update record 
        try {
            $model = LookupCity::find($reqParams['id']);
            if (!$model) {
                $response['messages']['errors'][] = 'Object not found.';
                return $this->sendBadRequest($validator->errors());
            }

            $model->update($reqParams);
            return $this->sendOk($response);

        } catch (Throwable $e) {
            Log::error($e);
            $response['messages']['errors'] = [$e->getMessage()];
            return $this->sendInternalServerError($e);
        }
    }

    /**
     * delete object.
     *
     * @param  App\Models\Page $page
     * @return Illuminate\Http\Response
     */
    public function delete($id)
    {
        $lookupCity = LookupCity::find($id);
        if ($lookupCity) {
            $lookupCity->delete();
            return $this->sendOk($response);

        } else {
            return $this->sendOk(null, Response::HTTP_NO_CONTENT);
        }
    }

    /**
     * return paginated list.
     *
     * @param  Illuminate\Http\Request $request
     * @return Illuminate\Http\Response
     */
    public function list(Request $request)
    {
        try {
            $page = 1;
            $page_size = 500;
            $sort_by = [['field' => 'id', 'order' => 'asc']]; 
            $select = [
                'id',
                'name',
                'country_id',
                'state_id',
                'status',
                'blueex_code'
            ];
            $filters = [];
            
            extract(array_filter($request->all()));

            $validationRules = [
                'state_id' => 'required'
            ];
    
            $validationMessages = [
                'state_id.required' => 'State Id is required.'
            ];
    
            $validator = Validator::make($filters, $validationRules, $validationMessages);
            if ($validator->fails()) {
                $response['messages'] = $validator->errors();
                return $this->sendBadRequest($validator->errors());
            }
            
            if ($page_size < 0 || $page_size > BaseController::$MAX_PAGE_SIZE) {
                $page_size = BaseController::$MAX_PAGE_SIZE;
            }

            // build query
            $query = LookupCity::where('state_id', $filters['state_id'])
                ->where('status', 'active');

            foreach ($sort_by as $key => $sort) {
                $query = $query->orderBy($sort['field'], $sort['order']);
            }

            $response = collect([ 'request_param' => array_filter($request->all()),])
                ->merge($query->paginate($page_size, $select, 'page', $page));
                
        } catch (Throwable $e) {
            Log::error($e);
            return $this->sendBadRequest(
                ['general' => [$e->getMessage()]],
                Response::HTTP_INTERNAL_SERVER_ERROR
            );
        }
        return $this->sendOk($response);
    }

    /**
     * return object.
     *
     * @param  Illuminate\Http\Request $request
     * @return Illuminate\Http\Response
     */
    public function find($id)
    {
        $lookupCity = LookupCity::find($id);
        if ($lookupCity) {
            return $this->sendOk(['lookup_city' => $lookupCity]);
        }
        return $this->sendOk(null, Response::HTTP_NO_CONTENT);
    }

    /**
     * find all data table object.
     *
     * @param  Illuminate\Http\Request $request
     * @return Illuminate\Http\Response
     */

    public function listDatatable(Request $request)
    {
        if (true || $request->ajax()) {
            $query = LookupCity::with('country')->select('lookup_cities.*');

            if ($request->get('search') && $request->get('search')['value']) {
                $query->whereRaw("lookup_cities.name like ?", ["%{$request->get('search')['value']}%"]);
            }

            return DataTables::of($query)
                ->filter(function ($query) use ($request) {
                })
                ->setRowAttr([
                    'canUpdate' => function ($row) {
                        return true;
                    },
                ])
                ->make(true);
        }
        abort(404);
    }

    /**
     * return object.
     *
     * @param  Illuminate\Http\Request $request
     * @return Illuminate\Http\Response
     */
    public function findByStatus($status)
    {
        $lookupCities = LookupCity::where('status', $status)->orderby('name', 'ASC')->get();
        return $this->sendOk(['lookup_cities' => $lookupCities]);
    }
}
