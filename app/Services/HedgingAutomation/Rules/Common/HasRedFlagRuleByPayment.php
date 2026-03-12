<?php

namespace App\Services\HedgingAutomation\Rules\Common;

use App\Models\Role;
use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class HasRedFlagRuleByPayment extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'jr-payment-analyst';

    public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool
    {
        $latestFlag = $user->application?->latestFlag;

        if (
            $latestFlag &&
            $latestFlag->color == '2' &&
            in_array($latestFlag?->commenter?->role?->name, Role::$payment_analysis_roles)
        ) {
            return $this->fail(self::ASSIGNEE_ROLE, 'Account flagged for suspicious trading behavior');
        }

        return $this->pass(self::ASSIGNEE_ROLE, 'Checks have been completed successfully.');
    }
}
