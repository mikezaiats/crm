<?php

namespace App\Services\HedgingAutomation\DTO;

class RuleViolation
{
    public function __construct(
        public readonly string $role,
        public readonly string $reason
    ) {
    }
}
