<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupAccBanks
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

use App\Models\AffiliateWebsite;
use Illuminate\Support\Str;

class LookupAccBanks extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupAccBanks', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupAccBank', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupAccBank', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupAccBank', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        if (AffiliateWebsite::getCurrentAffiliate() != AffiliateWebsite::getJordanSite()) {
            return [];
        }

        return [
            'id' => $object->id,
            'nameEn' => $object->getOriginal('beneficiary_bank'),
            'nameAr' => $object->translationObject('ar')->beneficiary_bank,
            'account' => (int) $object->real_account_number,
            'countryCode' => Str::substr($object->getOriginal('beneficiary_account_number'), 0, 2),
            'iban' => $object->beneficiary_account_number,
        ];
    }
}
