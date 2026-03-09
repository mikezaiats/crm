<?php

namespace App\Services\HedgingAutomation\DTO;

class RulePass
{
    public function __construct(
        public readonly string $role,
        public readonly string $reason
    ) {
    }
}
