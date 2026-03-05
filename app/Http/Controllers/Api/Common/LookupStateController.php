<?php

namespace App\Http\Controllers\Api\Common;

use App\Helpers\CommonHelper;
use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use App\Models\LookupState;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;
use Yajra\DataTables\Facades\DataTables;

class LookupStateController extends BaseController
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
                'name' => 'required',
                'abbreviation' => 'required',
                'country_id' => 'required',
            ];

            $validationMessages = [
                'name.required' => 'Name is required.',
                'abbreviation.required' => 'Abbreviation is required.',
                'country_id.required' => 'Country Id is required.',
            ];

            $validator = Validator::make(
                $reqParams,
                $validationRules,
                $validationMessages
            );
            if ($validator->fails()) {
                $response['messages'] = $validator->errors();
                return $this->sendBadRequest(
                    $validator->errors(),
                    Response::HTTP_BAD_REQUEST
                );
            }

            // create record
            try {
                $model = new LookupState($reqParams);
                $model->save();
                return $this->sendOk($response);
            } catch (Throwable $e) {
                Log::error($e);
                $response['messages']['errors'] = [$e->getMessage()];
                return $this->sendBadRequest(
                    ['general' => [$e->getMessage()]],
                    Response::HTTP_INTERNAL_SERVER_ERROR
                );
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
            'name' => 'required',
            'abbreviation' => 'required',
            'country_id' => 'required',
        ];

        $validationMessages = [
            'name.required' => 'Name is required.',
            'abbreviation.required' => 'Abbreviation is required.',
            'country_id.required' => 'Country Id is required.',
        ];

        $validator = Validator::make(
            $reqParams,
            $validationRules,
            $validationMessages
        );
        if ($validator->fails()) {
            $response['messages'] = $validator->errors();
            return $this->sendBadRequest(
                $validator->errors(),
                Response::HTTP_BAD_REQUEST
            );
        }

        // update record
        try {
            $model = LookupState::find($reqParams['id']);
            if (!$model) {
                $response['messages']['errors'][] = 'Object not found.';
                return $this->sendBadRequest(
                    $validator->errors()
                );
            }

            $model->update($reqParams);
            return $this->sendOk($response);
        } catch (Throwable $e) {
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
        $lookupState = LookupState::find($id);
        if ($lookupState) {
            $lookupState->delete();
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
            $select = ['id', 'name', 'abbreviation', 'country_id'];
            $filters = [];
            
            extract(array_filter($request->all()));

            $validationRules = [
                'country_id' => 'required',
            ];

            $validationMessages = [
                'country_id.required' => 'Country Id is required.',
            ];

            $validator = Validator::make(
                $filters,
                $validationRules,
                $validationMessages
            );
            if ($validator->fails()) {
                $response['messages'] = $validator->errors();
                return $this->sendBadRequest($validator->errors());
            }

            if ($page_size < 0 || $page_size > BaseController::$MAX_PAGE_SIZE) {
                $page_size = BaseController::$MAX_PAGE_SIZE;
            }

            // build query
            $query = LookupState::where('country_id', $filters['country_id']);

            foreach ($sort_by as $key => $sort) {
                $query = $query->orderBy($sort['field'], $sort['order']);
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
        $lookupState = LookupState::find($id);

        if ($lookupState) {
            return $this->sendOk(
                ['lookup_state' => $lookupState],
                Response::HTTP_OK
            );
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
            $query = LookupState::with('country')->select('lookup_states.*');

            if ($request->get('search') && $request->get('search')['value']) {
                $query->whereRaw('lookup_states.name like ?', [
                    "%{$request->get('search')['value']}%",
                ]);
                $query->orWhereRaw('lookup_states.abbreviation like ?', [
                    "%{$request->get('search')['value']}%",
                ]);
            }

            return DataTables::of($query)
                ->filter(function ($query) use ($request) {})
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
        $lookupStates = LookupState::where('status', $status)
            ->orderby('name', 'ASC')
            ->get();
        return $this->sendOk(
            ['lookup_states' => $lookupStates],
            Response::HTTP_OK
        );
    }
}
