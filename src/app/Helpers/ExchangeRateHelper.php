<?php

namespace App\Helpers;

use App\MetaTrader\MetaTrader5;

class ExchangeRateHelper
{
    public static function getExchangeRate($exchange_details = [], $priceType = null)
    {
        $result = [];

        if (!$priceType) {
            $priceType = 'BidLow';
        }

        if (array_key_exists('from_currency', $exchange_details) && array_key_exists('to_currency', $exchange_details)) {
            $meta_trader = new MetaTrader5();
            $result = $meta_trader->getNetAmount($exchange_details, $priceType);
            $result = json_decode($result, true);
        }

        return $result;
    }

    public static function getExchangePrice($from, $to, $direction = 'BidLow')
    {
        $price = $action = null;
        $symbol = $from . $to;

        if ($from === $to) {
            $price = 1;
            $action = 'Multiply';
        } else {
            $pairDetails = self::fetchPairDetails($symbol);
            if ($pairDetails) {
                $action = 'Multiply';
            } else {
                $symbol = $to . $from;
                $action = 'Divide';
                $pairDetails = self::fetchPairDetails($symbol);
            }

            if (!$pairDetails) {
                return;
            }

            $price = $pairDetails[$direction];
        }

        return [
            'symbol' => $symbol,
            'price' => $price,
            'action' => $action,
        ];
    }

    private static function fetchPairDetails($symbol)
    {
        $metatrader = new MetaTrader5();
        $response = $metatrader->getTickPrice($symbol);

        $data = json_decode((string) $response, true);

        if (isset($data['status']) && $data['status'] === 'success') {
            return array_first($data['data']);
        }

        return;
    }
}
