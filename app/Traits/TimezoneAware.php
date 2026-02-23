<?php

namespace App\Traits;

use Throwable;

trait TimezoneAware
{
    public function getAttributeValue($key)
    {
        try {
            if (!app()->runningInConsole() && in_array($key, $this->getAllDatesAttributes())) {
                return parent::getAttributeValue($key)?->timezone(app('localTimezone'));
            }
        } catch (Throwable $e) {
            report_error(
                ['table_name' => 'timezone trait >> ' . $this->getTable()]
            );
        }

        return parent::getAttributeValue($key);
    }

    private function getAllDatesAttributes(): array
    {
        $datetimeCasts = array_keys($this->getCasts(), 'datetime');

        $dateCasts = array_keys($this->getCasts(), 'date');

        $dates = $this->getDates();

        return [...$datetimeCasts, ...$dateCasts, ...$dates];
    }
}
