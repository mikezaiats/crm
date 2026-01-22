<?php

/**
 * Description of LookupCities
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupCities extends Manaf
{
    public function getCitiesByCountry(int $countryId): array
    {
        return $this->execute('api/Lookups/GetLookupCities', 'POST', [], $countryId);
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupCity', 'POST', $params);
    }

    public function update($params): array
    {
        return $this->execute('api/Lookups/UpdateLookupCity', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupCity', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'city' => $object->id,
            'cityNameEn' => $object->getOriginal('name'),
            'cityNameAr' => $object->translationObject('ar')->name,
            'country' => $object->country_id
        ];
    }
}
