<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupExtraCustomerInformationTypes
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupExtraCustomerInformationTypes extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupExtraCustomerInformationTypes', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupExtraCustomerInformationType', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupExtraCustomerInformationType', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupExtraCustomerInformationType', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'type' => $object->id,
            'descriptionEn' => $object->translationObject('en'),
            'descriptionAr' => $object->translationObject('ar'),
        ];
    }
}
