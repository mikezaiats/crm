<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ArrayIn implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    protected array $array;

    public function __construct(array $array)
    {
        $this->array = $array;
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
        return in_array($value, $this->array);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return __('the :attribute is invalid.');
    }
}
