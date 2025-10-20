<?php

namespace App\Imports;

use App\Models\CorporateEvent;
use App\Models\Instrument;
use App\Models\ProductCategory;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class CorporateEventSheetImport implements ToCollection, WithHeadingRow, WithValidation
{
    use Importable;

    public function collection(Collection $collection)
    {
        $productCategories = ProductCategory::query()->pluck('id', 'name')->toArray();
        $instruments = Instrument::query()->pluck('id', 'symbol')->toArray();

        $collection->lazy()->chunk(100)->each(function ($chunk) use ($productCategories, $instruments) {
            $data = $chunk->map(function ($row) use ($productCategories, $instruments) {
                $now = now()->toDateTimeString();
                $row['product_category_id'] = $productCategories[$row['market']];
                $row['instrument_id'] = $instruments[$row['company']];
                $row['status'] = $row['status'] === 'open' ? '1' : '0';
                $row['created_at'] = $now;
                $row['updated_at'] = $now;
                unset($row['market'], $row['company']);

                return $row->filter(fn ($value) => !is_null($value))->toArray();
            })->toArray();

            CorporateEvent::query()->insert($data);
        });
    }

    public function rules(): array
    {
        return [
            'market' => ['required', Rule::exists(ProductCategory::class, 'name')->withoutTrashed()],
            'company' => ['required', Rule::exists(Instrument::class, 'symbol')->withoutTrashed()],
            'title' => ['required', Rule::in(CorporateEvent::TITLES)],
            'distribution_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['open', 'close'])],
        ];
    }

    public function prepareForValidation($data, $index)
    {
        if (array_key_exists('distribution_date', $data)) {
            $data['distribution_date'] = Date::excelToDateTimeObject($data['distribution_date']);
        }

        return $data;
    }
}
