<?php

namespace App\Rules;

use App\Models\OfferScenarioDetail;
use Illuminate\Contracts\Validation\Rule;

class MaxConfigDetailValue implements Rule
{
    protected $max_value;

    protected $values;

    protected $apps;

    protected $categories_exist;

    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct(protected string $field, $values, $apps, $categories_exist)
    {
        $this->values = $values;
        $this->apps = $apps;
        $this->categories_exist = $categories_exist;
    }

    /**
     * @param $attribute
     * @param $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $values = explode('.', $attribute);
        $category_id = null ;

        if ($this->categories_exist) {
            $category_id = $values[4] ;
        }
        $details = $values[2];
        $scenario = $values[1];
        $ib_commission = 0;
        $this->max_value = OfferScenarioDetail::getMaxValue($details, $this->field);

        foreach ($this->apps as $app => $parent) {
            if ($category_id) {
                $ib_commission += $this->values['offer_scenario'][$scenario][$details][$app][$category_id]['max_ib_commission'];
            } else {
                $ib_commission += $this->values['offer_scenario'][$scenario][$details][$app]['max_ib_commission'];
            }
        }
        if ($this->max_value < $ib_commission) {
            return false;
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
        if (count($this->apps) == 1) {
            return "max value is $this->max_value.";
        } else {
            return "The sum of IB commissions should be less than $this->max_value.";
        }
    }
}
