<?php

namespace App\Traits;

trait LivewireComponent
{
    public function resetInputFields()
    {
        $att = array_keys($this->rules());

        foreach ($att as $field) {
            $this->$field = null;
        }
    }
}
