<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupQulifications
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupQulifications extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupQulifications', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupQulification', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupQulification', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupQulification', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'id' => $object->id,
            'qulificationEn' => $object->translationObject('en'),
            'qulificationAr' => $object->translationObject('ar'),
        ];
    }
}
