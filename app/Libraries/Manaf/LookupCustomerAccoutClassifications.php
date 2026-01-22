<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupCustomerAccoutClassifications
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupCustomerAccoutClassifications extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupCustomerAccoutClassifications', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupCustomerAccoutClassification', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupCustomerAccoutClassification', 'POST', $params);
    }

    public function delete($itemId)
    {
        return $this->execute('api/Lookups/DeleteLookupCustomerAccoutClassification', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'id' => $object->id,
            'nameEn' => $object->getOriginal('display_name'),
            'nameAr' => $object->translationObject('ar')->display_name,
            'gender' => 1,
        ];
    }
}
