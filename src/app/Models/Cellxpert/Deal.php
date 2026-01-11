<?php

namespace App\Models\Cellxpert;

use Illuminate\Database\Eloquent\Model;

class Deal extends Model
{
    protected $connection = 'cellxpert';

    protected $perPage = 50;

    protected $guarded = ['id'];
}
