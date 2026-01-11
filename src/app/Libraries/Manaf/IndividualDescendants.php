<?php

/**
 * Description of IndividualDescendants
 *
 * @author a.aleasha
 */

namespace App\Libraries\Manaf;

class IndividualDescendants extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/GetIndividualDescendants', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/InsertIndividualDescendant', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/UpdateIndividualDescendant', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/DeleteIndividualDescendant', 'POST', [], $itemId);
    }

    public function getByCustomer($customer): array
    {
        return $this->execute('api/GetIndividualDescendantsByCustomer', 'POST', [], $customer);
    }

    public function getByAccountNumber($accountNumber): array
    {
        return $this->execute('api/GetIndividualDescendantsByAccountNumber', 'POST', [], $accountNumber);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'id' => 1,
            'customer' => 1,
            'kycID' => 1,
            'parentID' => 1,
            'nameAr' => 'sample string 1',
            'nameEn' => 'sample string 2',
            'nameArSecondPart' => 'sample string 3',
            'nameArThirdPart' => 'sample string 4',
            'nameArFourthPart' => 'sample string 5',
            'nameEnSecondPart' => 'sample string 6',
            'nameEnThirdPart' => 'sample string 7',
            'nameEnFourthPart' => 'sample string 8',
        ];
    }
}
