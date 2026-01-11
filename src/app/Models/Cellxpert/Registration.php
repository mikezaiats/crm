<?php

namespace App\Models\Cellxpert;

use Illuminate\Support\Str;
use App\Jobs\CellxpertRegistrationJob;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $connection = 'cellxpert';

    protected $perPage = 50;

    protected $guarded = ['id'];

    /**
     * create new cellxpert registration inside a JOB.
     * @param mixed $user
     * @param mixed $cxd
     * @return mixed
     */
    public static function createNewRegistration($user, $cxd = null)
    {
        if (!$cxd || $user->cannot('access-cellxpert-app')) {
            return;
        }

        $ip_address = ip_address();
        $affiliate_id = self::getAffiliateIdFromCXD($cxd);

        dispatch(new CellxpertRegistrationJob($user, $cxd, $affiliate_id, $ip_address));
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
