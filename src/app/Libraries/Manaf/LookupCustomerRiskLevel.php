<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupCustomerRiskLevels
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupCustomerRiskLevel extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupCustomerRiskLevel', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupCustomerRiskLevel', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupCustomerRiskLevel', 'POST', $params);
    }

    public function delete($itemId)
    {
        return $this->execute('api/Lookups/DeleteLookupCustomerRiskLevel', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'id' => $object->id,
            'nameEn' => $object->translationObject('en'),
            'nameAr' => $object->translationObject('ar'),
        ];
    }
}
