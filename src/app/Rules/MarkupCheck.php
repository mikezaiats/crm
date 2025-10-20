<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\InvokableRule;

class MarkupCheck implements InvokableRule, DataAwareRule
{
    private $data;

    public function __invoke($attribute, $value, $fail)
    {
        $markup = $this->data['markup'];
        $lp = $this->data['lp'];
        $referral_and_ib_commission = $this->data['max_commission'];

        $profit_margin = $markup - ($lp + $referral_and_ib_commission);

        if ($profit_margin < 0) {
            return $fail('The profit margin should be greater than or equal 1');
        }

        return true;
    }

    public function setData($data)
    {
        $this->data = $data;

        return $this;
    }
}
