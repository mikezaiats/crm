<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupCompanyTypes
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupCompanyTypes extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupCompanyTypes', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupCompanyType', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupCompanyType', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupCompanyType', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'id' => $object->id,
            'typeEn' => $object->getOriginal('type'),
            'typeAr' => $object->translationObject('ar')->type,
        ];
    }
}
