<?php

/**
 * Description of LookupCities
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupCountries extends Manaf
{
    public function getCitiesByCountry(int $countryId): array
    {
        return $this->execute('api/Lookups/GetLookupCountries', 'POST', [], $countryId);
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupCountry', 'POST', $params);
    }

    public function update($params): array
    {
        return $this->execute('api/Lookups/UpdateLookupCountry', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupCountry', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'country' => $object->id,
            'countryNameEn' => $object->getOriginal('name'),
            'countryNameAr' => $object->translationObject('ar')->name,
            'Region' => $object->region,
            'CountryCode' => $object->country_code,
            'RiskLevel' => 1,
        ];
    }
}
