<?php

namespace App\Http\Controllers\Api\Common;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\LookupCountry;
use Illuminate\Support\Facades\Log;
use App\Helpers\CommonHelper;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class LookupCountryController extends BaseController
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
            'code_alpha2' => 'required',
            'name' => 'required',
            'code_num' => 'required'
        ];

        $validationMessages = [
            'code_alpha2.required' => 'Country code is required.',
            'name.required' => 'Name is required.',
            'code_num.required' => 'Dial code is required.'
        ];

        $validator = Validator::make($reqParams, $validationRules, $validationMessages);
        if ($validator->fails()) {
            $response['messages'] = $validator->errors();
            return $this->sendBadRequest($validator->errors());
        }


        // create record
        try {
            $model = new LookupCountry($reqParams);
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
            'code_alpha2' => 'required',
            'name' => 'required',
            'code_num' => 'required'
        ];

        $validationMessages = [
            'code_alpha2.required' => 'Alphabetic code required',
            'name.required' => 'Name is required.',
            'code_num.required' => 'Dial code is required.'
        ];

        $validator = Validator::make($reqParams, $validationRules, $validationMessages);
        if ($validator->fails()) {
            $response['messages'] = $validator->errors();
            return $this->sendBadRequest($validator->errors());
        }

        // update record 
        try {
            $model = LookupCountry::find($reqParams['id']);
            if (!$model) {
                $response['messages']['errors'][] = 'Object not found.';
                return $this->sendBadRequest($validator->errors());
            }

            $model->update($reqParams);
            return $this->sendOk($response);

        } catch (Throwable $e) {
            
            return $this->sendInternalServerError($e);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function delete($id)
    {
        try {
            LookupCountry::where('id', $id)->delete();
            return $this->sendOk(null, Response::HTTP_NO_CONTENT);
        } catch (Throwable $e) {
            return $this->sendInternalServerError($e);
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
            $select = ['id', 'name'];
            $filters = [];
            
            extract(array_filter($request->all()));

            if ($page_size < 0 || $page_size > BaseController::$MAX_PAGE_SIZE) {
                $page_size = BaseController::$MAX_PAGE_SIZE;
            }

            // build query
            $query = LookupCountry::where('status', 'active');

            foreach ($sort_by as $key => $sort) {
                $query = $query->orderBy(
                    $sort['field'],
                    $sort['order']
                );
            }

            $response = collect([
                'request_param' => array_filter($request->all()),
            ])->merge($query->paginate($page_size, $select, 'page', $page));
        } catch (Throwable $e) {
            return $this->sendInternalServerError($e);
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
        $lookupCountry = LookupCountry::find($id);

        if ($lookupCountry) {
            return $this->sendOk(['lookup_country' => $lookupCountry]);
        }
        return $this->sendOk(null, Response::HTTP_NO_CONTENT);
    }

    /**
     * return object.
     *
     * @param  Illuminate\Http\Request $request
     * @return Illuminate\Http\Response
     */
    public function findByStatus($status)
    {
        $lookupCountries = LookupCountry::where('status', $status)->orderby('name', 'ASC')->get();
        return $this->sendOk(['lookup_countries' => $lookupCountries]);
    }
}
