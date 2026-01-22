<?php

/**
 * Description of EntityRelatives
 *
 * @author a.aleasha
 */

namespace App\Libraries\Manaf;

class EntityRelatives extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/GetEntityRelatives', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/InsertEntityRelative', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/UpdateEntityRelative', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/DeleteEntityRelative', 'POST', [], $itemId);
    }

    public function getByCustomer($customer): array
    {
        return $this->execute('api/GetEntityRelativesByCustomer', 'POST', [], $customer);
    }

    public function getByAccountNumber($accountNumber): array
    {
        return $this->execute('api/GetEntityRelativesByAccountNumber', 'POST', [], $accountNumber);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'id' => 1,
            'customer' => 1,
            'entityKYCID' => 1,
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
