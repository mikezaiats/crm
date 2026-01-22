<?php

namespace App\Rules;

use App\Models\MtAccount;
use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;

class LoginNumberBelongsToAgent implements DataAwareRule, ValidationRule
{
    protected array $data = [];

    public function __construct(protected string $agentNumberInput = 'agent_number')
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $mtAccount = MtAccount::query()
            ->with(['mtGroup.tradingServer.tradingPlatform' , 'metaTraderRealAccount.mtUser'])
            ->realAccounts()
            ->activeAccount()
            ->firstWhere('login', $value);

        if (!$mtAccount) {
            $fail('The selected account is invalid.');

            return;
        }

        $agentNumber = $this->data[$this->agentNumberInput] ?? null;

        if (!$agentNumber) {
            $fail('The agent number is required before the login number');

            return;
        }

        if (!$mtAccount->metaTraderRealAccount) {
            $fail('The selected account is invalid.');

            return;
        }

        $metaTraderUser = $mtAccount->metaTraderRealAccount->mtUser;

        if (!$metaTraderUser) {
            $fail('The selected account is invalid.');

            return;
        }

        if ($agentNumber != $metaTraderUser->agent) {
            $fail('The selected account does not belong to the agent number.');
        }
    }

    public function setData(array $data): static
    {
        $this->data = $data;

        return $this;
    }
}
