<?php

namespace App\Models\Cellxpert;

use App\Models\BaseModel;
use App\Models\User;

class Lead extends BaseModel
{
    protected $connection = 'cellxpert';

    protected $perPage = 50;

    protected $guarded = ['id'];

    /**
     * Create a new Cellxpert lead record synchronously.
     */
    public static function createNewLead(User $user, $affiliate_id, $cxd): void
    {
        if (!$cxd || $user->cannot('access-cellxpert-app')) {
            return;
        }

        if (is_local_env()) {
            return;
        }

        $ip_address = ip_address();

        $is_registered = static::query()->where('lead_id', $user->application->id)->exists();
        if (!$is_registered) {
            static::query()->updateOrCreate([
                'lead_id' => $user->application->id,
            ], [
                'cxd' => $cxd,
                'affiliate_id' => $affiliate_id,
                'registration_date' => date('Y-m-d H:i:s'),
                'last_modification_date' => date('Y-m-d H:i:s'),
                'country_iso' => $user->country?->country_code,
                'ip_address' => $ip_address,
            ]);
        }
    }

    /**
     * Promote a lead to a registration record synchronously.
     */
    public static function LeadRegister(self $lead): void
    {
        if (is_local_env()) {
            return;
        }

        $ip_address = ip_address();

        Registration::query()->updateOrCreate([
            'user_id' => $lead->lead_id,
        ], [
            'cxd' => $lead->cxd,
            'affiliate_id' => $lead->affiliate_id,
            'registration_date' => date('Y-m-d H:i:s'),
            'last_modification_date' => date('Y-m-d H:i:s'),
            'country_iso' => $lead->country_iso,
            'ip_address' => $ip_address,
        ]);

        $lead->delete();
    }
}
