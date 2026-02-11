<?php

namespace App\Services\HedgingAutomation\Rules\Common;

use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class HeldBalanceRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'jr-payment-analyst';

    public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool
    {
        $heldTransactions = Transaction::query()
            ->where('application_id', $user->application_id)
            ->whereHas('transactionType', function ($query) {
                $query->where('name', Transaction::HELD);
            })
            ->get();

        $unheldTransactions = Transaction::query()
            ->where('application_id', $user->application_id)
            ->whereHas('transactionType', function ($query) {
                $query->where('name', Transaction::UNHELD);
            })
            ->get();

        $heldBalance = $heldTransactions->sum('usd_amount') - $unheldTransactions->sum('usd_amount');

        if ($heldBalance > 0) {
            return $this->fail(self::ASSIGNEE_ROLE, 'User has a held balance of $' . number_format($heldBalance, 2) . ' USD.');
        }

        return $this->pass(self::ASSIGNEE_ROLE, 'Checks have been completed successfully.');
    }
}
