<?php

namespace App\Models\IngotAe;

use App\Models\Application;
use App\Jobs\IngotAeCreateAppJob;
use App\Models\BaseModel;

class Registration extends BaseModel
{
    protected $connection = 'ingot_ae';

    protected $perPage = 50;

    protected $guarded = ['id'];

    public static function createNewRegistration(Application $app)
    {
        if (site_config('report_ae_db', $app->affiliateWebsite?->name) !== 'true') {
            return;
        }

        $app->refresh();

        if (!$app || !$app->isEligibleForIngotAe()) {
            return;
        }

        dispatch(new IngotAeCreateAppJob($app));
    }
}
