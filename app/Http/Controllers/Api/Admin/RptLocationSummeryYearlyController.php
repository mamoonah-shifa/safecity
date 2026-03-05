<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\BaseController;
use App\Models\RptLocationSummeryYearly;
use App\Helpers\CommonHelper;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Log;
use Throwable;

class RptLocationSummeryYearlyController extends BaseController
{
    public function __construct()
    {
        parent::__construct(RptLocationSummeryYearly::class);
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

            $query = $this->applyWhere($request, $query);

            $response = collect(['request_param' => array_filter($request->all())])
                ->merge($query->paginate($per_page, $select));

            return response()->json($response);
        } catch (ModelNotFoundException $e) {
            return $this->errorNotFound();
        }
    }

    public function allLocationReportData(Request $request)
    {
        try {
            $per_page = 500;
            $select = ['*'];
            $sort_by = [['field' => 'location_id_name', 'order' => 'asc']];

            $per_page = $per_page > 500 ? 500 : $per_page;

            $requestData = CommonHelper::filterEmptyValues($request->all());
            extract($requestData);

            $query = $this->modelClass::query();

            foreach ($sort_by as $sort) {
                $query->orderBy($sort['field'], $sort['order']);
            }

            $query = $this->applyWhere($request, $query);

            $response = collect(['request_param' => array_filter($request->all())])
                ->merge($query->paginate($per_page, $select));

            return response()->json($response);
        } catch (ModelNotFoundException $e) {
            return $this->errorNotFound();
        }
    }

    function applyWhere(Request $request, &$query)
    {
        if ($request->has("filters")) {
            // filter by id
            if ($request->has('filters.id')) {
                $query = $query->where('id', $request->input('filters.id'));
            }

            // filter by date
            if ($request->has('filters.date_from') && $request->has('filters.date_to')) {
                try {
                    $fromDate = Carbon::createFromFormat('Y-m-d', $request->input('filters.date_from'));
                    $toDate = Carbon::createFromFormat('Y-m-d', $request->input('filters.date_to'));
                    $query->where(function ($query) use ($fromDate, $toDate) {
                        $query->where('year', '>=', $fromDate->format("Y"))
                            ->where('year', '<=', $toDate->format("Y"));
                    });
                } catch (Throwable $e) {
                    Log::error($e);
                }
            }

            // filter by location_id
            if ($request->has('filters.location_id')) {
                $query = $query->where('location_id', $request->input('filters.location_id'));
            }

            // filter by date
            if ($request->has('filters.date')) {
                $query = $query->where('date', $request->input('filters.date'));
            }
        }
        return $query;
    }
}
