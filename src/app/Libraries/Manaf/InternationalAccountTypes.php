<?php

/**
 * Description of InternationalAccountTypes
 *
 * @author a.aleasha
 */

namespace App\Libraries\Manaf;

class InternationalAccountTypes extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/GetInternationalAccountTypes', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/InsertInternationalAccountType', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/UpdateInternationalAccountType', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/DeleteInternationalAccountType', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'id' => 1,
            'market' => 1,
            'accountNumber' => 1,
            'accountNameAr' => 'sample string 1',
            'accountNameEn' => 'sample string 2',
            'node' => 1,
            'minCustomerCommission' => 1.1,
            'additionalCommission' => 1.1,
            'marginable' => true,
            'shortSelling' => true,
            'commissionAccount' => 1,
            'sellingCommissionAccount' => 1,
            'managed' => true,
            'dividendsAccount' => 1,
            'toAccount' => 1,
            'pipAccount' => 1,
            'forwardAccount' => true,
            'coverageNode' => 1,
            'accruedCustodyFees' => 1,
            'exchange' => 'sample string 3',
        ];
    }
}
