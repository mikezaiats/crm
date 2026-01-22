<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of DefinitionCustomer
 *
 * @author l.alenooz
 */

namespace App\Libraries\Manaf;

class DefinitionCustomer extends Manaf
{
    public function DefineNewCustomer(array $params)
    {
        //        $params = [
        //            'accountType' => $AccountType,
        //            'forexTradeNumber' => $ForexTradeNumber,
        //            'tradingPlatform' => $TradingPlatform,
        //            'information' => $Information,
        //            'address' => $Address,
        //            'occupation' => $Occupation
        //        ];

        return $this->execute('api/Definitions/DefineNewCustomer', 'POST', $params);
    }

    public function UpdateCustomerInformation(array $params)
    {
        //        $params = [
        //            'accountType' => $AccountType,
        //            'forexTradeNumber' => $ForexTradeNumber,
        //            'tradingPlatform' => $TradingPlatform,
        //            'information' => $Information,
        //            'address' => $Address,
        //            'occupation' => $Occupation
        //        ];

        return $this->execute('api/Definitions/UpdateCustomerInformation', 'POST', $params);
    }
}
