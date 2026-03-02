<?php

namespace App\Models\Cellxpert;

use App\Jobs\CellxpertTransactionJob;
use App\Models\BaseModel;

class Transaction extends BaseModel
{
    protected $connection = 'cellxpert';

    protected $perPage = 50;

    protected $guarded = ['id'];

    /**
     * create new cellxpert transaction inside a JOB.
     * @param \App\Models\Transaction | null $transaction
     * @return mixed
     */
    public static function createNewTransaction(\App\Models\Transaction  | null $transaction)
    {
        if ($transaction->user->cannot('access-cellxpert-app')) {
            return;
        }

        dispatch(new CellxpertTransactionJob($transaction));
    }
}
