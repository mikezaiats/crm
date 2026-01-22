<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupServicePeriodType
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupServicePeriodType extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupServicePeriodType', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupServicePeriodType', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupServicePeriodType', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupServicePeriodType', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'id' => $object->id,
            'periodEn' => $object->translationObject('en'),
            'periodAr' => $object->translationObject('ar'),
            'alone' => true,
            'months' => true,
            'screenOrder' => 4,
            'yearParameters' => 4,
        ];
    }
}
