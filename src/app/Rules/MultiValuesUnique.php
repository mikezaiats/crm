<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\DB;

class MultiValuesUnique implements Rule
{
    public function __construct(
        protected string $filed_1,
        protected string $filed_2,
        protected string $table,
        protected $filed_1_value,
        protected $filed_2_value,
    ) {
    }

    public function passes($attribute, $value)
    {
        return DB::table($this->table)
            ->where($this->filed_1, $this->filed_1_value)
            ->where($this->filed_2, $this->filed_2_value)
            ->whereNull('deleted_at')->exists() ? false : true;
    }

    public function message()
    {
        return trans('validation.custom.already_used');
    }
}
