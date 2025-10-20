<?php

namespace App\Models;

use App\Models\Scopes\TranslationModelScopes;

use App\Helpers\TranslationHelper;
use Illuminate\Database\Eloquent\Model;

class TranslationModel extends Model
{
    use TranslationModelScopes;

    protected $translatable = [];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::created(function ($object) {
            TranslationHelper::createTranslation($object);
        });
    }

    public static function getTranslatedContent($data, $lang)
    {
        if ($lang != config('app.default_locale')) {
            foreach ($data as $item) {
                $item->translationObject($lang);
            }
        }

        return $data;
    }

    public function translations($lang = 'en')
    {
        return $this->hasMany(Translation::class, 'object_id')->where([
            'model_name' => class_basename($this),
            'locale' => $lang ?? locale(),
        ]);
    }

    public function getTranslatable()
    {
        return $this->translatable;
    }

    public function translationObject($locale)
    {
        $translation_object = $this->translations($locale)->get();
        if (count($translation_object) > 0) {
            foreach ($translation_object as $key => $value) {
                $this->{$value->field_name} = $value->value;
            }
        }

        $this->locale = $locale;

        return $this;
    }

    public function save(array $options = [])
    {
        $locales = config('app.locales');
        if ($this->locale == config('app.default_locale') || !in_array($this->locale, array_keys($locales))) {
            unset($this->locale);
            parent::save();
        } else {
            TranslationHelper::updateTranslation($this);
        }

        return true;
    }

    public function delete()
    {
        TranslationHelper::deleteTranslation($this);
        parent::delete();
    }

    public function getAttributeValue($key)
    {
        if (!in_array($key, $this->getTranslatable())) {
            return parent::getAttributeValue($key);
        }

        if (!array_key_exists('fields', $this->attributesToArray())) {
            return parent::getAttributeValue($key);
        }

        $fields = json_decode($this->attributesToArray()['fields'] ?? '', true);

        if (array_key_exists($key, ($fields ?? [])) && !blank($fields[$key])) {
            return $fields[$key];
        }

        return parent::getAttributeValue($key);
    }
}
