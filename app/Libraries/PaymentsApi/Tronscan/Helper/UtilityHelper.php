<?php

namespace App\Libraries\PaymentsApi\Tronscan\Helper;

class UtilityHelper
{
    public static function convertTetherAmount($data)
    {
        $decimal = $data['decimals'];
        $amount = $data['amount_str'];

        return (float) $amount / pow(10, $decimal);
    }
}
