<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ArrayAtLeastItems implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct(protected int $at_least)
    {
    }

    /**
     * @param $attribute
     * @param $value
     * @return bool|int
     */
    public function passes($attribute, $value)
    {
        if (!empty($value)) {
            return count(array_filter(collect(array_filter($value))->flatten()->toArray())) >= $this->at_least;
        }

        return false;
    }

    /**
     * @return string
     */
    public function message()
    {
        return "You must select al least $this->at_least scenario ";
    }
}
