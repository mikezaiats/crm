<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\DynamicLeverageCalculator;
use App\Http\Controllers\Controller;
use App\Models\Instrument;
use App\Models\InstrumentCategoryTier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DynamicLeverageCalculatorController extends Controller
{
    /**
     * @throws ValidationException
     */
    public function calculate(Request $request): array
    {
        $symbols = $this->validate($request, [
            'symbols' => [
                'required',
                'array',
            ],
            'symbols.*.symbol' => [
                'required',
                'string',
                Rule::exists(Instrument::class, 'symbol')->withoutTrashed(),
            ],
            'symbols.*.price' => [
                'required',
                'numeric',
                function ($attribute, $value, $fail) {
                    if ($value <= 0) {
                        $fail('The price must be greater than 0.');
                    }
                },
            ],
            'symbols.*.volume' => [
                'required',
                'numeric',
                function ($attribute, $value, $fail) use ($request) {
                    $index = explode('.', $attribute)[1];

                    if ($value <= 0) {
                        $fail('The '.$attribute.' must be greater than 0.');
                    }

                    $maxBasedCategory = InstrumentCategoryTier::query()
                        ->whereHas('instrumentCategory', function ($q) use ($request, $index) {
                            $q->whereHas('instruments', function ($q) use ($request, $index) {
                                $q->where('symbol', $request->input("symbols.$index.symbol"));
                            });
                        })
                        ->max('volume_to');

                    if ($value > $maxBasedCategory) {
                        $fail('The volume must be less than or equal to '.$maxBasedCategory.'.');
                    }
                },
            ],
        ]);

        return DynamicLeverageCalculator::calculateLeverage($symbols);
    }
}
