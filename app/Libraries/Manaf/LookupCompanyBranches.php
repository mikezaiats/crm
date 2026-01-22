<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupCompanyBranches
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupCompanyBranches extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupCompanyBranches', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupCompanyBranche', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupCompanyBranche', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupCompanyBranche', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'id' => $object->id,
            'branchNameEn' => $object->translationObject('en'),
            'branchNameAr' => $object->translationObject('ar'),
        ];
    }
}
