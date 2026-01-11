<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupIndividualSectors
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupIndividualSectors extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupIndividualSectors', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupIndividualSector', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupIndividualSector', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupIndividualSector', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'sector' => $object->id,
            'sectorNameEn' => $object->getOriginal('name'),
            'sectorNameAr' => $object->translationObject('ar')->name,
        ];
    }
}
