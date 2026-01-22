<?php

namespace App\Helpers;

use App\MetaTrader\MetaTrader5;
use App\Models\Instrument;
use App\Models\InstrumentCategory;

class DynamicLeverageCalculator
{
    public static function calculateLeverage($data): array
    {
        $symbols = collect($data['symbols'])
            ->pluck('volume', 'symbol')
            ->toArray();

        // Fetch instruments and their categories
        $instruments = Instrument::query()
            ->whereIn('symbol', array_keys($symbols))
            ->with('instrumentCategory')
            ->get();

        // group symbols by categories
        $groupedSymbols = $instruments->groupBy(fn ($instrument) => $instrument->instrumentCategory->name ?? 'Unknown')
            ->mapWithKeys(function ($group, $categoryName) use ($symbols) {
                return [
                    $categoryName => $group->mapWithKeys(fn ($instrument) => [
                        $instrument->symbol => $symbols[$instrument->symbol] ?? null,
                    ]),
                ];
            })->toArray();

        $tierCapacity = []; // to track remaining capacity for each tier in a category
        $totalMargins = []; // store margins for each category
        $overallMargin = 0; // total margin across all categories

        foreach ($groupedSymbols as $category => $symbols) {
            $categoryMargin = 0;

            $instrumentCategory = InstrumentCategory::query()
                ->where('name', $category)
                ->with(['tiers'])
                ->first();

            $categoryTiers = $instrumentCategory?->tiers->sortBy('volume_to') ?? collect();

            if ($categoryTiers->isEmpty()) {
                continue;
            }

            // initialize remaining capacity for each tier
            if (!isset($tierCapacity[$category])) {
                $tierCapacity[$category] = $categoryTiers->mapWithKeys(function ($tier) {
                    return [
                        $tier->id => $tier->volume_to - $tier->volume_from,
                    ];
                });
            }

            foreach ($symbols as $symbol => $volume) {
                // if there is a price with take it from the input else, it will get the price from mt
                $priceFromInput = collect($data['symbols'])
                    ->where('symbol', $symbol)
                    ->pluck('price')
                    ->first();

                $price = !blank($priceFromInput) ? $priceFromInput : self::getPrice($symbol);

                $symbolInfo = self::getSymbolInfo($symbol);

                if (!$price || !$symbolInfo) {
                    continue;
                }

                $contractSize = $symbolInfo['ContractSize'];

                $profitCurrency = $symbolInfo['CurrencyProfit'];

                $usdPrice = ExchangeRateHelper::getExchangeRate([
                    'transfer_amount' => $price,
                    'from_currency' => $profitCurrency,
                    'to_currency' => 'USD',
                ]);

                if ($usdPrice['status'] == 'success') {
                    $usdPrice = $usdPrice['data']['net_amount'];
                } else {
                    continue;
                }

                $symbolMargin = 0;

                foreach ($categoryTiers as $tier) {
                    $tierId = $tier->id;
                    $remainingCapacity = $tierCapacity[$category][$tierId] ?? 0;

                    if ($remainingCapacity <= 0) {
                        continue; // skip fully used tiers
                    }

                    $tierVolume = min($volume, $remainingCapacity); // use only available capacity
                    $tierMargin = self::calculateTierMargin($usdPrice, $contractSize, $tierVolume, $tier->max_leverage);

                    $symbolMargin += $tierMargin;
                    $volume -= $tierVolume; // reduce remaining symbol volume
                    $tierCapacity[$category][$tierId] -= $tierVolume; // update tier's remaining capacity

                    if ($volume <= 0) {
                        break; // stop if the entire volume is processed
                    }
                }

                $categoryMargin += $symbolMargin;
            }

            $totalMargins[$category] = round($categoryMargin, 2); // store the total margin for the category
            $overallMargin += $categoryMargin; // add category margin to overall total
        }

        return [
            'categories' => $totalMargins,
            'total' => round($overallMargin, 2),
        ];
    }

    /**
     * Calculate margin for a specific tier.
     */
    private static function calculateTierMargin(float $price, float $contractSize, float $volume, float $leverage): float
    {
        return $price * ($volume * $contractSize) / $leverage;
    }

    private static function getPrice(string $symbol)
    {
        $metaTrader5 = new MetaTrader5();

        $price = null;
        $priceResponse = $metaTrader5->getTickPrice($symbol);
        $priceResponse = json_decode($priceResponse, true);
        if ($priceResponse['status'] === 'success' && !empty($priceResponse['data'])) {
            $tickPrice = $priceResponse['data'][0];
            $price = $tickPrice['Bid'] ?? null;
        }

        return $price;
    }

    private static function getSymbolInfo(string $symbol)
    {
        $metaTrader5 = new MetaTrader5();

        $symbolResponse = $metaTrader5->getSymbolDetails($symbol);
        $symbolResponse = json_decode($symbolResponse, true);

        if ($symbolResponse['status'] === 'success' && isset($symbolResponse['data']) && !empty($symbolResponse['data'])) {
            return $symbolResponse['data'];
        }
    }
}
