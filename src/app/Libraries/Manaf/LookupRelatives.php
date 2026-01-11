<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupRelatives
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupRelatives extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupRelatives', 'POST');
    }

    public function insert(array $params)
    {
        return $this->execute('api/Lookups/InsertLookupRelative', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupRelative', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupRelative', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'id' => $object->id,
            'relativeNameEn' => $object->translationObject('en'),
            'relativeNameAr' => $object->translationObject('ar'),
            'isGuardian' => true,
        ];
    }
}
