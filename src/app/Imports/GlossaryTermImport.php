<?php

namespace App\Imports;

use App\Models\GlossaryTerm;
use App\Models\Translation;
use Maatwebsite\Excel\Concerns\ToArray;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GlossaryTermImport implements ToArray, WithHeadingRow
{
    public function array(array $array)
    {
        $clearText = function ($text) {
            return str($text)->trim()
                ->squish()
                ->toString();
        };

        $now = now();
        foreach ($array as $term) {
            $englishTerm = $clearText($term['english_term']);
            $arabicTerm = $clearText($term['arabic_term']);
            $englishExplanation = $clearText($term['english_explanation']);
            $arabicExplanation = $clearText($term['arabic_explanation']);

            $glossaryTerm = GlossaryTerm::query()->firstOrCreate([
                'term' => $englishTerm,
                'definition' => $englishExplanation,
            ]);

            Translation::query()->upsert([
                [
                    'model_name' => class_basename($glossaryTerm),
                    'object_id' => $glossaryTerm->id,
                    'locale' => 'ar',
                    'field_name' => 'term',
                    'value' => $arabicTerm,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
                [
                    'model_name' => class_basename($glossaryTerm),
                    'object_id' => $glossaryTerm->id,
                    'locale' => 'ar',
                    'field_name' => 'definition',
                    'value' => $arabicExplanation,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ], ['model_name', 'field_name', 'object_id', 'locale'], ['value', 'updated_at']);
        }
    }
}
