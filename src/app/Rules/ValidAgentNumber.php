<?php

namespace App\Rules;

use App\Models\MtGroup;
use App\Models\MtAccount;
use Illuminate\Contracts\Validation\Rule;

class ValidAgentNumber implements Rule
{
    public function passes($attribute, $value)
    {
        return MtAccount::where('login', $value)
            ->activeAccount()
            ->whereHas('mtGroup', function ($query) {
                $query->whereIn('account_type', MtGroup::AGENT_ACCOUNT_TYPES);
            })
            ->exists();
    }

    public function message()
    {
        return 'The selected agent number is invalid.';
    }
}
