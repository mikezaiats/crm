<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;
use Exception;

class CustomEncryptedCast implements CastsAttributes
{
    /**
     * Cast the given value.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        if (blank($value)) {
            return $value;
        }

        try {
            return Crypt::decrypt($value, false);
        } catch (Exception $e) {
            report_error(['table_name' => 'custom_encrypted_cast_decrypt'], $e);

            return $value;
        }
    }

    /**
     * Prepare the given value for storage.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        if (blank($value)) {
            return $value;
        }

        try {
            return Crypt::encrypt($value, false);
        } catch (Exception $e) {
            report_error(['table_name' => 'custom_encrypted_cast_encrypt'], $e);

            return $value;
        }
    }
}
