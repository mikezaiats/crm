<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupCompanyActivities
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupCompanyActivities extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupCompanyActivities', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupCompanyActivity', 'POST', $params);
    }

    public function update($params): array
    {
        return $this->execute('api/Lookups/UpdateLookupCompanyActivity', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupCompanyActivity', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'id' => $object->id,
            'companyActivityEn' => $object->translationObject('en'),
            'companyActivityAr' => $object->translationObject('ar'),
            'riskLevel' => $object,
        ];
    }
}
