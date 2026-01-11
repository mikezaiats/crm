<?php

namespace App\Helpers;

class ArrayStufZerosHelper
{
    /**
     * Filling out the missing array data to zeros
     *
     * @var array (array_dates) -- required
     *
     * @return array
     */
    public static function fill($array_dates)
    {
        $resutl = [];

        foreach ($array_dates as $date) {
            $resutl[$date] = 0;
        }

        return $resutl;
    }
}
