<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupJobs
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupJobs extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupJobs', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupJob', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupJob', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupJob', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'id' => $object->id,
            'jobNameEn' => $object->getOriginal('name'),
            'jobNameAr' => $object->translationObject('ar')->name,
            'riskLevel' => 1,
        ];
    }
}
