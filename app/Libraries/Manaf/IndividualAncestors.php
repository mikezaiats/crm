<?php

/**
 * Description of IndividualAncestors
 *
 * @author a.aleasha
 */

namespace App\Libraries\Manaf;

class IndividualAncestors extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/GetIndividualAncestors', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/InsertIndividualAncestor', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/UpdateIndividualAncestor', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/DeleteIndividualAncestor', 'POST', [], $itemId);
    }

    public function getByCustomer($customer): array
    {
        return $this->execute('api/GetIndividualAncestorsByCustomer', 'POST', [], $customer);
    }

    public function getByAccountNumber($accountNumber): array
    {
        return $this->execute('api/GetIndividualAncestorsByAccountNumber', 'POST', [], $accountNumber);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'id' => 1,
            'customer' => 1,
            'kycID' => 1,
            'typeID' => 1,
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
