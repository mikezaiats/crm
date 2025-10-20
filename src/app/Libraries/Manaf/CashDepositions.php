<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of CashDepositions
 *
 * @author l.alenooz
 */

namespace App\Libraries\Manaf;

class CashDepositions extends Manaf
{
    public function depositionByTradeNumber(array $params): array
    {
        return $this->execute('api/Transactions/CashDepositionByTradeNumber', 'POST', $params);
    }

    public function depositionByAccountType(array $params): array
    {
        return $this->execute('api/Transactions/CashDepositionByAccountType', 'POST', $params);
    }

    public function executeCashDeposition(array $params): array
    {
        return $this->execute('api/Transactions/ExecuteCashDeposition', 'POST', $params);
    }

    public function getParametersFromObject($object, $method = null): array
    {
        return [
            'tradeNumber' => $object->id,
            'accountNumber' => 123,
            'accountType' => 22,
            'parent' => 22,
            'nationalNumber' => 'test',
            'documentNo' => 'test',
            'bankID' => 1,
            'bankNo' => 'test',
            'bankAccountNo' => 'test',
            'accountNo' => 'test',
            'settlementDays' => 7,
            'customerAccountAmount' => 7.0,
            'bankAmount' => 7.0,
            'description' => 'test test',
            'descriptionEn' => 'test test',
            'depositorIsNotAccountOwner' => true,
            'depositorName' => 'test test',
            'directToBank' => true,
        ];
    }
}
