<?php

namespace App\Helpers;

class CommonHelper
{

    /**
     * remove NULL values
     *
     * @return array
     */
    static function filterEmptyValues($arr)
    {
        return array_filter($arr,  function($var) {
            return ($var !== NULL || $var !== "");
        });
    }
}
