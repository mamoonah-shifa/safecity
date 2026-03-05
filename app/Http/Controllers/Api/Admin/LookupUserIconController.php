<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\BaseController;
use App\Models\LookupUserIcon;

class LookupUserIconController  extends BaseController
{
    public function __construct()
    {
        parent::__construct(LookupUserIcon::class);
    }
}
