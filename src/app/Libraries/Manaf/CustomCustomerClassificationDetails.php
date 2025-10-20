<?php

/**
 * Description of CustomCustomerClassificationDetails
 *
 * @author a.aleasha
 */

namespace App\Libraries\Manaf;

class CustomCustomerClassificationDetails extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/GetCustomCustomerClassificationDetails', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/InsertCustomCustomerClassificationDetail', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/UpdateCustomCustomerClassificationDetail', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/DeleteCustomCustomerClassificationDetail', 'POST', [], $itemId);
    }

    public function getByCustomer($customer): array
    {
        return $this->execute('api/GetCustomCustomerClassificationDetailsByCustomer', 'POST', [], $customer);
    }

    public function getByAccountNumber($accountNumber): array
    {
        return $this->execute('api/GetCustomCustomerClassificationDetailsByAccountNumber', 'POST', [], $accountNumber);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'id' => 1,
            'customer' => 1,
            'customClassification' => 1,
        ];
    }
}
