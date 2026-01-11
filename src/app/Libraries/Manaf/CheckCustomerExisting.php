<?php

/**
 * Description of CheckCustomerExisting
 *
 * @author a.aleasha
 */

namespace App\Libraries\Manaf;

class CheckCustomerExisting extends Manaf
{
    public function checkByNationalNumber($nationalNumber): array
    {
        return $this->execute('api/Definitions/CheckCustomerExisting', 'POST', [], $nationalNumber);
    }

    public function checkByNatDocNo(array $params): array
    {
        return $this->execute('api/Definitions/CheckCustomerExistingNatDoc', 'POST', $params);
    }

    public function checkByTradeNumber($tradeNumber): array
    {
        return $this->execute('api/GetCustomerByTradeNumber', 'POST', [], $tradeNumber);
    }

    public function checkByAccountNumber($accountNumber): array
    {
        return $this->execute('api/GetCustomerByAccountNumber', 'POST', [], $accountNumber);
    }

    public function getParametersFromObject($object, $method): array
    {
        return match ($method) {
            'checkByNationalNumber' => $this->getNationalNumber($object),
            'checkByNatDocNo' => [
                'nationalNumber' => $this->getNationalNumber($object),
                'documentNo' => 'test',
                'accountNumber' => 'test',
            ],
            'checkByTradeNumber' => $object,
            'checkByAccountNumber' => $object,
        };
    }
}
