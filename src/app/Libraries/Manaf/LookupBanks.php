<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupBanks
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

use Illuminate\Support\Str;

class LookupBanks extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupBanks', 'POST');
    }

    public function insert($params): array
    {
        return $this->execute('api/Lookups/InsertLookupBank', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupBank', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupBank', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'bank' => $object->id,
            'bankNameEng' => $object->getOriginal('beneficiary_bank'),
            'bankNameAr' => $object->translationObject('ar')->beneficiary_bank,
            'bankcode' => Str::substr($object->getOriginal('beneficiary_account_number'), 4, 4),
        ];
    }
}
