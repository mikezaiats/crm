<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupJobTitles
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupJobTitles extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupJobTitles', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupJobTitle', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupJobTitle', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupJobTitle', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'id' => $object->id,
            'jobTitleEn' => $object->translationObject('en'),
            'jobTitleAr' => $object->translationObject('ar'),
        ];
    }
}
