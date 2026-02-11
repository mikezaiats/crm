<?php

namespace App\Services\HedgingAutomation\Rules\Common;

use App\Models\Transaction;
use App\Models\User;
use App\Services\FraudScoreService;
use App\Services\HedgingAutomation\Rules\BaseHedgingRule;

class FruadIndicatorRule extends BaseHedgingRule
{
    private const ASSIGNEE_ROLE = 'jr-payment-analyst';

    private const FRAUD_SCORE_THRESHOLD = 4;

    public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool
    {
        $result = app(FraudScoreService::class)->calculate($user->application_id);
        $fraudScore = $result['fraudScore'];

        if ($fraudScore >= self::FRAUD_SCORE_THRESHOLD) {
            return $this->fail(self::ASSIGNEE_ROLE, 'Account has a high fraud score of ' . $fraudScore);
        }

        return $this->pass(self::ASSIGNEE_ROLE, 'Checks have been completed successfully. Fraud score: ' . $fraudScore);
    }
}
