<?php

namespace App\Models\IngotAe;

use App\Models\Application;
use App\Jobs\IngotAeCreateAppJob;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $connection = 'ingot_ae';

    protected $perPage = 50;

    protected $guarded = ['id'];

    public static function createNewRegistration(Application $app)
    {
        $app->refresh();

        if (!$app || !$app->isEligibleForIngotAe()) {
            return;
        }

        dispatch(new IngotAeCreateAppJob($app));
    }
}
