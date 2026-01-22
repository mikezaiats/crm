<?php

namespace App\Rules;

use App\Models\Transaction;
use Illuminate\Contracts\Validation\Rule;

class UniqueExtraTx implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct(private $payment_method)
    {
        $this->payment_method = $payment_method;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        if ($value && $this->payment_method) {
            return Transaction::query()
                ->where('extra_transaction_id', $value)
                ->where('source', $this->payment_method)
                ->whereIn('status', ['0', '1'])
                ->doesntExist();
        }

        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return trans('validation.unique');
    }
}
