<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupMedia
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupMedia extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupMedia', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupMedia', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupMedia', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupMedia', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'id' => $object->id,
            'mediaEn' => $object->translationObject('en'),
            'mediaAr' => $object->translationObject('ar'),
        ];
    }
}
