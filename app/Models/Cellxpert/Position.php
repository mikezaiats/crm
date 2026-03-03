<?php

namespace App\Models\Cellxpert;

use App\Models\BaseModel;

class Position extends BaseModel
{
    protected $connection = 'cellxpert';

    protected $perPage = 50;
}
