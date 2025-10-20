<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupTitles
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupTitles extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupTitles', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupTitle', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupTitle', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupTitle', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'title' => $object->id,
            'titleEn' => $object->translationObject('en'),
            'titleAr' => $object->translationObject('ar'),
        ];
    }
}
