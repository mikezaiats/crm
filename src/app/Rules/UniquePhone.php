<?php

namespace App\Rules;

use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Validation\Rule;

class UniquePhone implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    private $phone_number;

    private $user_id;

    public function __construct(
        $phone_number,
        $user_id = null,
        protected string $table = 'users',
        protected string $column = 'phone'
    ) {
        $this->phone_number = $phone_number;
        $this->user_id = $user_id;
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
        $phoneVariants = $this->generatePhoneVariants($this->phone_number);

        return !DB::table($this->table)
            ->where('id', '!=', $this->user_id)
            ->whereIn($this->column, $phoneVariants)
            ->whereNull('deleted_at')
            ->exists();
    }

    /**
     * Generate all possible phone number variants.
     *
     *
     * @param string $phoneNumber
     * @return array
     */
    private function generatePhoneVariants(string $phoneNumber): array
    {
        // Basic transformations
        $withPlus = $phoneNumber; // Original with +
        $withoutPlus = str_replace('+', '', $phoneNumber); // Without +

        // Remove dashes (-) and plus (+)
        $withoutPlusAndDashes = str_replace(['+', '-'], '', $phoneNumber);
        $withoutDashes = str_replace('-', '', $phoneNumber); // Only dashes removed

        // International format: Replace leading + with 00
        $with00Prefix = preg_replace('/^\+/', '00', $phoneNumber);
        $with00AndNoDashes = str_replace(['+', '-'], '', $with00Prefix); // No +/-

        // Case: Add "00" if + exists and digits remain only
        $withLeading00Digits = '00' . preg_replace('/[^\d]/', '', $phoneNumber);

        // Case: Remove everything before the first dash (-) and add leading 0
        $afterFirstDashWithZero = '0' . substr($phoneNumber, strpos($phoneNumber, '-') + 1);

        return array_unique([
            $withPlus,
            $withoutPlus,
            $withoutDashes,
            $withoutPlusAndDashes,
            $with00Prefix,
            $with00AndNoDashes,
            $withLeading00Digits,
            $afterFirstDashWithZero,
        ]);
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
