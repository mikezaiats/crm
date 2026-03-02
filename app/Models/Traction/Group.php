<?php

namespace App\Models\Traction;

use App\Models\BaseModel;

class Group extends BaseModel
{
    protected $connection = 'traction';

    protected $perPage = 50;

    protected $guarded = ['id'];

    public const UPDATED_AT = null;
}
