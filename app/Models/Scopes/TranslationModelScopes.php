<?php

namespace App\Models\Scopes;

use Illuminate\Support\Facades\DB;

trait TranslationModelScopes
{
    public function scopeTranslated($query, $locale = null): mixed
    {
        if ($locale) {
            $lang = $locale;
        } else {
            $lang = session('locale') ?? app()->getLocale();
        }

        $class = class_basename(static::class);
        $table = $this->getTable();

        $join = DB::raw(
            ("( SELECT  translations.object_id ,
                    JSON_OBJECTAGG(translations.field_name, translations.value) as fields
                    FROM translations
                    WHERE translations.model_name = '{$class}'
                    AND translations.locale = '{$lang}'
                    AND translations.value IS NOT NULL
                    GROUP BY translations.object_id
                ) as {$table}_trans")
        );

        return $query->leftJoin($join, fn ($q) => $q->on("{$table}_trans.object_id", "{$table}.id"));
    }
}
