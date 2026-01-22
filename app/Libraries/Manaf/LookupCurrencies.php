<?php

/**
 * Description of LookupCurrencies
 *
 * @author m.alqum | a.aleasha
 */

namespace App\Libraries\Manaf;

class LookupCurrencies extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupCurrencies', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupCurrency', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupCurrency', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupCurrency', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'currency' => $object->id,
            'accountNumber' => $object->id,
            'nameEn' => $object->getOriginal('currency'),
            'nameAr' => $object->translationObject('ar')->currency,
            'doubleAr' => '',
            'doubleEn' => '',
            'pluralAr' => '',
            'pluralEn' => '',
            'fractionAr' => '',
            'fractionEn' => '',
            'symbol' => $object->code,
            'highConversionRate' => '0.1',
            'midConversionRate' => '1.5',
            'lowConversionRate' => '3.0',
            'numberOfDigits' => 3,
        ];
    }
}
