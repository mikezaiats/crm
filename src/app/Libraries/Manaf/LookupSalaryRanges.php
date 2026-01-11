<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupSalaryRanges
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupSalaryRanges extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupSalaryRanges', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupSalaryRange', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupSalaryRange', 'POST', $params);
    }

    public function delete($itemId)
    {
        return $this->execute('api/Lookups/DeleteLookupSalaryRange', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'id' => $object->id,
            'fromAmount' => 'test',
            'toAmount' => 'yyyy',
            'annual' => true,
        ];
    }
}
