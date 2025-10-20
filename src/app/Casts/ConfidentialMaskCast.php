<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class ConfidentialMaskCast implements CastsAttributes
{
    protected static ?bool $mask = null;

    protected static function shouldMask(): bool
    {
        if (self::$mask !== null) {
            return self::$mask;
        }

        $flag = false;
        if ($user = auth()->user()) {
            $flag = (bool) optional($user->role)->hasSettingsValue('encrypt_confidential_data');
        }

        return self::$mask = $flag;
    }

    public function get(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        if (!self::shouldMask()) {
            return $value;
        }

        return string_mask($value);
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        return $value;
    }
}
