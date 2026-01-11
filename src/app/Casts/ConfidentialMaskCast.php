<?php

namespace App\Casts;

use App\Models\Application;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class ConfidentialMaskCast implements CastsAttributes
{
    protected ?bool $mask = null;

    protected function shouldMask(Model $model, string $key): bool
    {
        if ($this->mask !== null) {
            return $this->mask;
        }

        $flag = false;
        if ($user = auth()->user()) {
            $flag = (bool) optional($user->role)->hasSettingsValue('encrypt_confidential_data');

            if (in_array($key, ['email', 'phone']) && $model::class === User::class) {
                $isSalesOrMarketing = in_array($user->role?->name, [...Role::$sales_roles, ...Role::$marketing_roles]);

                if ($isSalesOrMarketing) {
                    if ($model->application_id === null || $model->application_id !== $user->application_id) {
                        $flag = in_array($model->application_id, Application::getDoNotContactApplicationIds());
                    }
                }
            }
        }

        return $this->mask = $flag;
    }

    public function get(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        if (! $this->shouldMask($model, $key)) {
            return $value;
        }

        return string_mask($value);
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        return $value;
    }
}
