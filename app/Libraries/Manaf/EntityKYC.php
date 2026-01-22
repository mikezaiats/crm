<?php

/**
 * Description of EntityKYC
 *
 * @author a.aleasha
 */

namespace App\Libraries\Manaf;

class EntityKYC extends Manaf
{
    public function getAll()
    {
        return $this->execute('api/GetEntityKYC', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/InsertEntityKYC', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/UpdateEntityKYC', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/DeleteEntityKYC', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'id' => $object->id,
            'customerType' => 1,
            'companyType' => $object->company->company_type_id,
            'sector' => $object->company->company_type_id,
            'notAccountBeneficiary' => false,
            'hasAuthority' => true,
            'riskLevel' => 1,
            'identifierPhone' => $object->mainUser->phone,
            'lastUpdateDate' => $object->updated_at->toDateTimeString(),
            'taxCountry' => 1,
            'establishmentCountry' => $object->company->country_id ?: $object->mainUser->country_id,
        ];
    }
}
