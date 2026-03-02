<?php

namespace App\Models\Cellxpert;

use App\Models\BaseModel;
use App\Models\MtAccount;

class Account extends BaseModel
{
    protected $connection = 'cellxpert';

    protected $perPage = 50;

    protected $guarded = ['id'];

    /**
     * Create a new MT account record in the Cellxpert database synchronously.
     */
    public static function createMtAccount(MtAccount $account): void
    {
        if (!$account) {
            return;
        }

        $account->loadMissing(['application.mainUser']);

        if ($account->application->mainUser->cannot('access-cellxpert-app')) {
            return;
        }

        if (is_local_env()) {
            return;
        }

        $is_registered = Registration::query()->where('user_id', $account->application_id)->exists();
        if ($is_registered) {
            $account->loadMissing([
                'mtGroup.tradingPlatform:id,name',
                'mtGroup.tradingServer:id,name',
            ]);

            if ($account->mtGroup->account_type == 'real') {
                static::query()->updateOrCreate([
                    'login' => $account?->login,
                    'platform' => $account?->mtGroup?->tradingPlatform?->name,
                    'server_name' => $account?->mtGroup?->tradingServer?->name,
                    'type' => $account?->mtGroup?->account_type,
                ], [
                    'user_id' => $account?->application_id,
                ]);
            }
        }
    }

    /**
     * Update an existing MT account record in the Cellxpert database synchronously.
     */
    public static function updateMtAccount(MtAccount $account): void
    {
        if (!$account) {
            return;
        }

        $account->loadMissing(['application.mainUser']);

        if ($account->application->mainUser->cannot('access-cellxpert-app')) {
            return;
        }

        if (is_local_env()) {
            return;
        }

        $is_registered = Registration::query()->where('user_id', $account->application_id)->exists();
        if ($is_registered) {
            $account->loadMissing([
                'mtGroup.tradingPlatform',
                'mtGroup.tradingServer',
            ]);

            if ($account->mtGroup->account_type == 'real') {
                static::query()->updateOrCreate([
                    'login' => $account?->login,
                    'platform' => $account?->mtGroup?->tradingPlatform?->name,
                    'type' => $account?->mtGroup?->account_type,
                    'user_id' => $account?->application_id,
                ], [
                    'server_name' => $account?->mtGroup?->tradingServer?->name,
                ]);
            }
        }
    }
}
