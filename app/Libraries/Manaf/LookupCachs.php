<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupCachs
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupCachs extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupCachs', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupCach', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupCach', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupCach', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'id' => $object->id,
            'nameEn' => $object->translationObject('en'),
            'nameAr' => $object->translationObject('ar'),
            'account' => 1,
            'bank' => 1,
        ];
    }
}
