<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupDocumentTypes
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupDocumentTypes extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupDocumentTypes', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupDocumentType', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupDocumentType', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupDocumentType', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'document' => $object->id,
            'documentEn' => $object->getOriginal('name'),
            'documentAr' => $object->translationObject('ar')->name,
        ];
    }
}
