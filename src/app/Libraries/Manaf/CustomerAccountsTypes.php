<?php

/**
 * Description of CustomerAccountsTypes
 *
 * @author a.aleasha
 */

namespace App\Libraries\Manaf;

class CustomerAccountsTypes extends Manaf
{
    public function getAll($accountNumber): array
    {
        return $this->execute('api/GetAllAccountTypes', 'POST', [], $accountNumber);
    }

    public function getDetails($id): array
    {
        return $this->execute('api/GetCustomerAccountTypeDetails', 'POST', [], $id);
    }

    public function getDetailsByCustomerID($customer): array
    {
        return $this->execute('api/GetCustomerAccountTypesDetailsByCustomerID', 'POST', [], $customer);
    }

    public function getDetailsByAccountNumber($accountNumber): array
    {
        return $this->execute('api/GetCustomerAccountTypesDetailsByAccountNumber', 'POST', [], $accountNumber);
    }

    public function addDetailsDetailsByCustomer(array $params): array
    {
        return $this->execute('api/AddAllAccountTypesDetailsByCustomer', 'POST', $params);
    }

    public function addAllDetailsByAccountNumber(array $params): array
    {
        return $this->execute('api/AddAllAccountTypesDetailsByAccountNumber', 'POST', $params);
    }

    public function addSelectedByCustomer(array $params): array
    {
        return $this->execute('api/AddSelectedAccountTypesByCustomer', 'POST', $params);
    }

    public function addSelectedByAccountNumber(array $params): array
    {
        return $this->execute('api/AddSelectedAccountTypesByAccountNumber', 'POST', $params);
    }

    public function addSpecificByCustomer(array $params): array
    {
        return $this->execute('api/AddSpecificAccountTypesByCustomer', 'POST', $params);
    }

    public function addSpecificAccountNumber(array $params): array
    {
        return $this->execute('api/addspecificaccounttypesbyaccountnumber', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/UpdateAccountTypeDetails', 'POST', $params);
    }

    public function requestAllDetailsByCustomer(array $params): array
    {
        return $this->execute('api/RequestAllAccountTypesDetailsByCustomer', 'POST', $params);
    }

    public function requestAllDetailsByAccountNumber(array $params): array
    {
        return $this->execute('api/RequestAllAccountTypesDetailsByAccountNumber', 'POST', $params);
    }

    public function requestSelectedByCustomer(array $params): array
    {
        return $this->execute('api/RequestSelectedAccountTypesByCustomer', 'POST', $params);
    }

    public function requestSelectedByAccountNumber(array $params): array
    {
        return $this->execute('api/RequestSelectedAccountTypesByAccountNumber', 'POST', $params);
    }

    public function requestSpecificByCustomer(array $params): array
    {
        return $this->execute('api/RequestSpecificAccountTypesByCustomer', 'POST', $params);
    }

    public function requestSpecificByAccountNumber(array $params): array
    {
        return $this->execute('api/RequestSpecificAccountTypesByAccountNumber', 'POST', $params);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'tradingPlatform' => 0,
            'customer' => 1,
            'accountNumber' => 1,
            'isIBCustomer' => true,
            'forexTradeNumber' => 1,
        ];
    }
}
