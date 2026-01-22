<?php

/**
 * Description of CustomerClassificationDetails
 *
 * @author a.aleasha
 */

namespace App\Libraries\Manaf;

class CustomerClassificationDetails extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/GetCustomerClassificationDetails', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/InsertCustomerClassificationDetail', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/UpdateCustomerClassificationDetail', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/DeleteCustomerClassificationDetail', 'POST', [], $itemId);
    }

    public function getByCustomer($customer): array
    {
        return $this->execute('api/GetCustomerClassificationDetailsByCustomer', 'POST', [], $customer);
    }

    public function getByAccountNumber($accountNumber): array
    {
        return $this->execute('api/GetCustomerClassificationDetailsByAccountNumber', 'POST', [], $accountNumber);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'id' => 1,
            'customer' => 1,
            'classificationDetails' => 'sample string 1',
        ];
    }
}
