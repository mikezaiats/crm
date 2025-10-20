<?php

/**
 * Description of CustomerAccountBenificiaries
 *
 * @author a.aleasha
 */

namespace App\Libraries\Manaf;

class CustomerAccountBenificiaries extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/GetCustomerAccountBenificiaries', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/InsertCustomerAccountBenificiary', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/UpdateCustomerAccountBenificiary', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/DeleteCustomerAccountBenificiary', 'POST', [], $itemId);
    }

    public function getByCustomer($customer): array
    {
        return $this->execute('api/GetCustomerAccountBenificiariesByCustomer', 'POST', [], $customer);
    }

    public function getByAccountNumber($accountNumber): array
    {
        return $this->execute('api/GetCustomerAccountBenificiariesByAccountNumber', 'POST', [], $accountNumber);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'customer' => 1,
            'accountNumber' => 1,
            'id' => 1,
            'benificiaryNameAr' => 'sample string 1',
            'benificiaryNameEn' => 'sample string 2',
            'gender' => 1,
            'workPlace' => 'sample string 3',
            'workAddress' => 'sample string 4',
            'workCountry' => 1,
            'phone' => 'sample string 5',
            'nationality' => 1,
            'isCustomer' => true,
            'sourceOfIncome' => 'sample string 6',
            'birthCountry' => 1,
        ];
    }
}
