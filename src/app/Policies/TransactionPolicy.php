<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Transaction;
use App\Enums\TransactionEnum;
use Illuminate\Auth\Access\HandlesAuthorization;

class TransactionPolicy
{
    use HandlesAuthorization;

    public function cancel_transaction(User $user, Transaction $transaction)
    {
        $workflow = TransactionEnum::getWorkflow();

        $transaction->loadAggregate('application', 'affiliate_website_id');
        $transaction->loadAggregate('transactionType', 'name');
        $transaction->loadAggregate('role', 'name');

        if ($user->role_name
            && array_key_exists($transaction->application_affiliate_website_id, $workflow)
            && array_key_exists($transaction->transaction_type_name, $workflow[$transaction->application_affiliate_website_id])
            && $transaction->role_name == $workflow[$transaction->application_affiliate_website_id][$transaction->transaction_type_name]['assign_to_role']) {
            return true;
        }
    }
}
