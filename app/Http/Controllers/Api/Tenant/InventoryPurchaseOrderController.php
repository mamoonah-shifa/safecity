<?php

namespace App\Http\Controllers\Api\Tenant;

use App\Http\Controllers\Api\BaseController;
use App\Models\Tenants\InventoryPurchaseOrder;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class InventoryPurchaseOrderController extends BaseController
{
    static $requestParamForCreate = ['po_num', 'order_date', 'inventory_product_id', 'vendor_id', 'quantity', 'quantity_unit_id', 'purchase_price', 'total_weight', 'total_cost', 'details', 'order_status_id', 'payment_status_id'];
    static $requestParamForUpdate = ['id', 'po_num', 'order_date', 'inventory_product_id', 'vendor_id', 'quantity', 'quantity_unit_id', 'purchase_price', 'total_weight', 'total_cost', 'details', 'order_status_id', 'payment_status_id'];


    static $validationMessagesForCreate = [
        'po_num.required' => 'Purchase order number is required.',
        'inventory_product_id.required' => 'Product is required.',
        'order_date.required' => 'Order date is required.',
        'vendor_id.required' => 'Vendor is required.',
        'quantity.required' => 'Quantity is required.',
        'quantity_unit_id.required' => 'Quantity unit is required.',
        'purchase_price.required' => 'Purchase price is required.',
    ];

    static $validationMessagesForUpdate = [
        'id.required' => 'Id is required.',
        'po_num.required' => 'Purchase order number is required.',
        'inventory_product_id.required' => 'Product is required.',
        'order_date.required' => 'Order date is required.',
        'vendor_id.required' => 'Vendor is required.',
        'quantity.required' => 'Quantity is required.',
        'quantity_unit_id.required' => 'Quantity unit is required.',
        'purchase_price.required' => 'Purchase price is required.',
    ];


    public function __construct()
    {
        parent::__construct(InventoryPurchaseOrder::class);
    }

    public function getValidationRulesForCreate(&$reqParams)
    {
        return [
            'po_num' => 'required',
            'inventory_product_id' => 'required',
            'order_date' => 'required',
            'vendor_id' => 'required',
            'quantity' => 'required',
            'quantity_unit_id' => 'required',
            'purchase_price' => 'required'
        ];
    }

    public function getValidationRulesForUpdate(&$reqParams)
    {
        return [
            'id' => 'required',
            'po_num' => 'required',
            'inventory_product_id' => 'required',
            'order_date' => 'required',
            'vendor_id' => 'required',
            'quantity' => 'required',
            'quantity_unit_id' => 'required',
            'purchase_price' => 'required'
        ];
    }

    public function applyListFilter(Builder &$query, &$filters): void
    {
        // filter PO Number 
        if (array_key_exists('po_num', $filters) && !empty($filters['po_num'])) {
            $query->where('po_num', 'LIKE', '%' . $filters['po_num'] . '%');
        }

        // filter order_date
        if (array_key_exists('order_date', $filters) && !empty($filters['order_date'])) {
            $filters['order_date_obj'] = Carbon::parse($filters['order_date']);
            $query->where('order_date', $filters['order_date_obj']);
        }
    }

}
