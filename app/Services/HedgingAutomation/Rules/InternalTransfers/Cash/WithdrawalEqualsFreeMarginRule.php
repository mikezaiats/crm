<?php

namespace App\Services\HedgingAutomation\Rules\InternalTransfers\Cash;

use App\Models\MTSync\Real\MTRealAccount;
use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class WithdrawalEqualsFreeMarginRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'hedging';

    public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool
    {
        $senderAccount = MTRealAccount::query()
            ->where('mt_account_id', $transaction->sender_mt_account_id)
            ->first();

        if (!$senderAccount) {
            return false;
        }

        $freeMargin = $senderAccount->free_margin ?? 0;

        if ($amount >= $freeMargin) {
            return $this->fail(self::ASSIGNEE_ROLE, 'Cash account withdrawal exceeds or equal available free margin (credit not included)');
        }

        return false;
    }
}
