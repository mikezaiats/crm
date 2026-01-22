<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupBranches
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupBranches extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupBranches', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupBranch', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupBranch', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupBranch', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'branch' => $object->id,
            'branchNameEn' => $object->translationObject('en'),
            'branchNameAr' => $object->translationObject('ar'),
            'branchCode' => 1,
            'bank' => 1,
        ];
    }
}
