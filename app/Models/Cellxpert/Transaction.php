<?php

namespace App\Models\Cellxpert;

use App\Models\BaseModel;

class Transaction extends BaseModel
{
    protected $connection = 'cellxpert';

    protected $perPage = 50;

    protected $guarded = ['id'];

    /**
     * Create a new Cellxpert transaction record synchronously.
     */
    public static function createNewTransaction(\App\Models\Transaction|null $transaction): void
    {
        if ($transaction->user->cannot('access-cellxpert-app')) {
            return;
        }

        if (is_local_env()) {
            return;
        }

        $is_registered = Registration::query()->where('user_id', $transaction->application_id)->exists();
        $transaction_type = $transaction?->transactionType?->key;

        if ($is_registered && in_array($transaction_type, ['deposit', 'withdrawal'])) {
            static::query()->create([
                'user_id' => $transaction->application_id,
                'transaction_id' => $transaction->id,
                'type' => $transaction_type,
                'amount' => $transaction->rec_amount,
                'date' => $transaction->executed_at ?? now(),
                'base_currency' => $transaction->recCurrency?->code,
                'product_id' => null,
            ]);
        }
    }
}
