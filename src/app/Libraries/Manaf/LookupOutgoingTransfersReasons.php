<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupOutgoingTransfersReasons
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupOutgoingTransfersReasons extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupOutgoingTransfersReasons', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupOutgoingTransfersReason', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupOutgoingTransfersReason', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupOutgoingTransfersReason', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'id' => $object->id,
            'descriptionEn' => $object->translationObject('en'),
            'descriptionAr' => $object->translationObject('ar'),
        ];
    }
}
