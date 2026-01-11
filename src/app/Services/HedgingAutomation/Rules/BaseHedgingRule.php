<?php

namespace App\Services\HedgingAutomation\Rules;

use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\DTO\RuleViolation;

abstract class BaseHedgingRule
{
    protected ?RuleViolation $violation = null;

    abstract public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool;

    public function violation(): ?RuleViolation
    {
        return $this->violation;
    }

    protected function fail(string $role, string $reason): bool
    {
        $this->violation = new RuleViolation($role, $reason);

        return true;
    }
}
