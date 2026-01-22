<?php

namespace App\Rules;

use App\Models\MtAccount;
use App\Models\MtGroup;
use Illuminate\Contracts\Validation\Rule;

class UniqueMtAccount implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    private $mt_group_id;

    private $id;

    public function __construct($mt_group_id, $id = null)
    {
        $this->mt_group_id = $mt_group_id;
        $this->id = $id;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $login
     * @return bool
     */
    public function passes($attribute, $login)
    {
        if (!$this->mt_group_id) {
            return false;
        }

        $mtGroup = MtGroup::query()->where('id', $this->mt_group_id)->first();
        if (!$mtGroup) {
            return false;
        }

        $result = MtAccount::query()
            ->where('login', $login)
            ->whereHas('mtGroup', function ($g) use ($mtGroup) {
                $g->where('trading_server_id', $mtGroup->trading_server_id);
                $g->where('account_type', $mtGroup->account_type);
            });

        // ignore the id check when update
        if ($this->id) {
            $result->where('id', '!=', $this->id);
        }

        $result = $result->exists();

        return !$result;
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
