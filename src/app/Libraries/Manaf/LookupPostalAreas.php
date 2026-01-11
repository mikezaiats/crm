<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupPostalAreas
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupPostalAreas extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupPostalAreas', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupPostalArea', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupPostalArea', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupPostalArea', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'id' => $object->id,
            'postalAreaNameEn' => $object->translationObject('en'),
            'postalAreaNameAr' => $object->translationObject('ar'),
            'postalCode' => '1',
        ];
    }
}
