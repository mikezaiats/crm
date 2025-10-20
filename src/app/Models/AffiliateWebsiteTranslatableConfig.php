<?php

namespace App\Models;

use App\Models\Scopes\AffiliateWebsiteTranslatableConfigScopes;

use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class AffiliateWebsiteTranslatableConfig extends TranslationModel
{
    use IngotTrait;
    use AffiliateWebsiteTranslatableConfigScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public const INPUT_TYPES = [
        'text',
        'number',
        'date',
        'color',
        'email',
        'file',
        'password',
        'tel',
        'time',
        'url',
        'textarea',
        'wysiwyg',
    ];

    protected $guarded = ['id'];

    protected $translatable = [
        'value',
    ];

    protected $perPage = 50;

    public static function getCurrentAffiliateConfig($key = null, $affiliate_name = null, $lang = null)
    {
        if ($loadedTransConfigs = config('global_trans_config')) {
            if ((!$affiliate_name || ($affiliate_name && $affiliate_name == request()->getHost()))
                && (!$lang || (array_key_exists('lang_content', $loadedTransConfigs) && $lang == $loadedTransConfigs['lang_content']))) {
                if ($key) {
                    if (is_array($key)) {
                        $array_config = [];
                        foreach ($key as $k) {
                            if (array_key_exists($k, $loadedTransConfigs)) {
                                $array_config[$k] = $loadedTransConfigs[$k];
                            }
                        }

                        return $array_config;
                    } else {
                        if (array_key_exists($key, $loadedTransConfigs)) {
                            return  $loadedTransConfigs[$key];
                        }
                    }
                } else {
                    return $loadedTransConfigs;
                }
            }
        }

        if (!$affiliate_name) {
            $affiliate_name = request()->getHost();
        }

        if (!$lang) {
            $lang = app()->getLocale();
        }

        $config = self::whereHas('affiliateWebsite', function ($q) use ($affiliate_name) {
            $q->where('name', $affiliate_name)
            ->orWhereJsonContains('aliases', $affiliate_name);
        });

        if ($key) {
            $config->where('key', $key);
        }

        $config = self::getTranslatedContent($config->get(), $lang)->pluck('value', 'key');

        if ($key) {
            $config = $config->first();
        } else {
            $config = $config->toArray();
        }

        return $config;
    }

    public function affiliateWebsite()
    {
        return $this->belongsTo(AffiliateWebsite::class);
    }
}
