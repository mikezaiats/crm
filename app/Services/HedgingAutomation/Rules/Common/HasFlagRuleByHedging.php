<?php

namespace App\Services\HedgingAutomation\Rules\Common;

use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class HasFlagRuleByHedging extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'hedging';

    public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool
    {
        if ($user->application?->latestFlag && $user->application?->latestFlag?->commenter->role->name == 'hedging') {
            return $this->fail(self::ASSIGNEE_ROLE, 'Account flagged for suspicious trading behavior');
        }

        return $this->pass(self::ASSIGNEE_ROLE, 'Checks have been completed successfully.');
    }
}
