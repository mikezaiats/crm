<?php

namespace App\Models\Cellxpert;

use App\Models\BaseModel;

class Deal extends BaseModel
{
    protected $connection = 'cellxpert';

    protected $perPage = 50;

    protected $guarded = ['id'];
}
