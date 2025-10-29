<?php

namespace App\Observers;

use App\Events\Transaction\TransactionCreated;
use App\Events\Transaction\TransactionUpdated;
use App\Models\Transaction;
use App\Models\TransactionLog;

class TransactionObserver
{
    public function saved(Transaction $transaction)
    {
        if ($transaction->isDirty()) {
            TransactionLog::query()->create([
                'transaction_id' => $transaction->id,
                'user_id' => $transaction->user_id,
                'application_id' => $transaction->application_id,
                'transaction_type_id' => $transaction->transaction_type_id,
                'status' => $transaction->status,
                'app_payment_id' => $transaction->app_payment_id,
                'source' => $transaction->source,
                'ip_address' => ip_address(),
                'comment' => $transaction->comment,
                'req_amount' => $transaction->req_amount,
                'req_currency' => $transaction->req_currency,
                'rec_amount' => $transaction->rec_amount,
                'rec_currency' => $transaction->rec_currency,
                'exchange_rate' => $transaction->exchange_rate,
                'role_id' => $transaction->role_id,
                'sender_mt_account_id' => $transaction->sender_mt_account_id,
                'rec_mt_account_id' => $transaction->rec_mt_account_id,
                'app_wallet_id' => $transaction->app_wallet_id,
                'extra_transaction_id' => $transaction->extra_transaction_id,
                'usd_amount' => $transaction->usd_amount,
                'site_bank_id' => $transaction->site_bank_id,
                'executed_by' => (auth()->user()?->id ?? $transaction->executed_by) ?? null,
                'proceed_by' => $transaction->proceed_by ?? null,
            ]);
        }

        if ($transaction->wasRecentlyCreated) {
            TransactionCreated::dispatch($transaction);
        } else {
            TransactionUpdated::dispatch($transaction);
        }
    }

    public function saving(Transaction $transaction)
    {
        if ($transaction->isDirty('status') || !$transaction->wallet_balance_after_transaction) {
            $wallet_info = $transaction->balanceAfterTransaction();
            $transaction->wallet_balance_after_transaction = $wallet_info['balance'] ?? null;
            $transaction->wallet_currency_after_transaction = $wallet_info['currency'] ?? null;

            if ($transaction->status == '1') {
                $transaction->usd_amount = $transaction->getUsdAmount();
                if (!$transaction->executed_at) {
                    $transaction->executed_at = now();
                }
            }
        }
    }

    public function updating(Transaction $transaction)
    {
        $old_status = $transaction->getRawOriginal('status');
        $new_status = $transaction->getAttributes()['status'];

        if ($new_status != $old_status && $new_status != 0) {
            if (!$transaction->executed_at) {
                $transaction->executed_at = now();
            }
        }
    }
}
