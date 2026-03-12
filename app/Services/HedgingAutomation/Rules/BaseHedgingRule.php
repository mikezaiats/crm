<?php

namespace App\Services\HedgingAutomation\Rules;

use App\Models\Transaction;
use App\Models\User;
use App\Services\HedgingAutomation\DTO\RulePass;
use App\Services\HedgingAutomation\DTO\RuleViolation;

abstract class BaseHedgingRule
{
    protected ?RuleViolation $violation = null;

    protected ?RulePass $pass = null;

    abstract public function matches(User $user, float $amount, string $transactionType, ?Transaction $transaction = null): bool;

    public function violation(): ?RuleViolation
    {
        return $this->violation;
    }

    public function passInfo(): ?RulePass
    {
        return $this->pass;
    }

    protected function fail(string $role, string $reason): bool
    {
        $this->violation = new RuleViolation($role, $reason);

        return true;
    }

    protected function pass(string $role, string $reason): bool
    {
        $this->pass = new RulePass($role, $reason);

        return false;
    }
}
