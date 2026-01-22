<?php

namespace App\Traits;

use App\Models\ErrorLog;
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
            ErrorLog::query()->create([
                'user_id' => auth()->user()?->id ?? null,
                'application_id' => auth()->user()?->application_id ?? null,
                'table_name' => 'timezone trait >> ' . $this->getTable(),
                'error' => $e->getMessage() ?? null,
                'ip_address' => ip_address(),
                'request' => json_encode(request()->all()),
            ]);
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
