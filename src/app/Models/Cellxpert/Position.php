<?php

namespace App\Models\Cellxpert;

use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    protected $connection = 'cellxpert';

    protected $perPage = 50;
}
