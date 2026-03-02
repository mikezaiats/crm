<?php

namespace App\Models\Cellxpert;

use App\Models\Application;
use App\Models\BaseModel;
use Illuminate\Support\Str;

class Registration extends BaseModel
{
    protected $connection = 'cellxpert';

    protected $perPage = 50;

    protected $guarded = ['id'];

    /**
     * Create a new Cellxpert registration record synchronously.
     */
    public static function createNewRegistration($user, $cxd = null): void
    {
        if (!$cxd || $user->cannot('access-cellxpert-app')) {
            return;
        }

        if (is_local_env()) {
            return;
        }

        $ip_address = ip_address();
        $affiliate_id = self::getAffiliateIdFromCXD($cxd);

        $application_id = Affiliate::query()->where('affiliate_id', $affiliate_id)->first()?->user_id;
        if ($application_id) {
            $parent_app = Application::query()->where('id', $application_id)->withAggregate('appType', 'name')->first();
            if ($parent_app) {
                $parent_app_type = $parent_app->app_type_name;

                $cxd = str_replace(['cxd=', 'bta='], ['', ''], $cxd);

                if (in_array($parent_app_type, ['affiliate', 'hybrid'])) {
                    Lead::createNewLead($user, $affiliate_id, $cxd);
                } else {
                    $cxd = !Str::contains($cxd, '_') ? ($cxd . '_0') : $cxd;
                    static::query()->updateOrCreate([
                        'user_id' => $user->application_id,
                    ], [
                        'cxd' => $cxd,
                        'affiliate_id' => $affiliate_id,
                        'last_modification_date' => now(),
                        'country_iso' => $user->country?->country_code,
                        'ip_address' => $ip_address,
                    ]);
                }
            }
        }
    }

    public static function getAffiliateIdFromCXD($cxd)
    {
        if (request()->has('affid')) {
            return request()->affid;
        }

        if (request()->hasAny(['cxd', 'bta']) || Str::contains($cxd, ['_', 'bta'])) {
            $pattern = '/\d+/';
            if (preg_match($pattern, $cxd, $matches)) {
                return (int) $matches[0];
            }
        }

        return 1;
    }
}
