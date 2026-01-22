<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupPortfolioTypes
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupPortfolioTypes extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupPortfolioTypes', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupPortfolioType', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupPortfolioType', 'POST', $params);
    }

    public function delete($itemId): array
    {
        return $this->execute('api/Lookups/DeleteLookupPortfolioType', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'porfolioType' => $object->id,
            'descriptionEn' => $object->translationObject('en'),
            'descriptionAr' => $object->translationObject('ar'),
            'memo' => '1',
        ];
    }
}
