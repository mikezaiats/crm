<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupRegions
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupRegions extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupRegions', 'POST');
    }

    public function insert($params): array
    {
        return $this->execute('api/Lookups/InsertLookupRegion', 'POST', $params);
    }

    public function update($params): array
    {
        return $this->execute('api/Lookups/UpdateLookupRegion', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupRegion', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'region' => $object->id,
            'regionNameEn' => $object->translationObject('en'),
            'regionNameAr' => $object->translationObject('ar'),
        ];
    }
}
