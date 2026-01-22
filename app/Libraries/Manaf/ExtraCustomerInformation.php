<?php

/**
 * Description of ExtraCustomerInformation
 *
 * @author a.aleasha
 */

namespace App\Libraries\Manaf;

class ExtraCustomerInformation extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/GetExtraCustomerInformation', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/InsertExtraCustomerInformation', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/UpdateExtraCustomerInformation', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/DeleteExtraCustomerInformation', 'POST', [], $itemId);
    }

    public function getByCustomer($customer): array
    {
        return $this->execute('api/GetExtraCustomerInformationByCustomer', 'POST', [], $customer);
    }

    public function getByAccountNumber($accountNumber): array
    {
        return $this->execute('api/GetExtraCustomerInformationByAccountNumber', 'POST', [], $accountNumber);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'id' => 1,
            'customer' => 1,
            'type' => 1,
            'description' => 'sample string 1',
            'approved' => true,
        ];
    }
}
