<?php

namespace App\Models\Cellxpert;

use App\Models\MtAccount;
use Illuminate\Database\Eloquent\Model;
use App\Jobs\CellxpertCreateMtAccountJob;
use App\Jobs\CellxpertUpdateMtAccountJob;

class Account extends Model
{
    protected $connection = 'cellxpert';

    protected $perPage = 50;

    protected $guarded = ['id'];

    /**
     * It creates a new account in the cellxpert database inside a JOB.
     *
     * @param MtAccount $account
     */
    public static function createMtAccount(MtAccount $account)
    {
        if (!$account) {
            return;
        }

        $account->loadMissing(['application.mainUser',]);
        if ($account->application->mainUser->cannot('access-cellxpert-app')) {
            return;
        }

        dispatch(new CellxpertCreateMtAccountJob($account));
    }

    /**
     * It updates a new account in the cellxpert database inside a JOB.
     *
     * @param MtAccount $account
     */
    public static function updateMtAccount(MtAccount $account)
    {
        if (!$account) {
            return;
        }

        $account->loadMissing(['application.mainUser',]);
        if ($account->application->mainUser->cannot('access-cellxpert-app')) {
            return;
        }

        dispatch(new CellxpertUpdateMtAccountJob($account));
    }
}
