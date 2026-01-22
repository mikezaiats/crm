<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of LookupMarkets
 *
 * @author m.alqum
 */

namespace App\Libraries\Manaf;

class LookupMarkets extends Manaf
{
    public function getAll(): array
    {
        return $this->execute('api/Lookups/GetLookupMarkets', 'POST');
    }

    public function insert(array $params): array
    {
        return $this->execute('api/Lookups/InsertLookupMarket', 'POST', $params);
    }

    public function update(array $params): array
    {
        return $this->execute('api/Lookups/UpdateLookupMarket', 'POST', $params);
    }

    public function delete($itemId)
    {
        return $this->execute('api/Lookups/DeleteLookupMarket', 'POST', [], $itemId);
    }

    public function getParametersFromObject($object): array
    {
        return [
            'market' => $object->id,
            'marketEn' => $object->translationObject('en'),
            'marketAr' => $object->translationObject('ar'),
            'brokerageMarket' => true,
            'region' => 1,
            'referenceMarket' => 1,
            'marketLink' => 1,
            'baseCurrency' => 1,
            'regionGroup' => 1,
            'closePriceScale' => 1,
            'exchange' => 'sample string 3',
        ];
    }
}
