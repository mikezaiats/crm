<?php

namespace App\Models\Traction;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    protected $connection = 'traction';

    protected $perPage = 50;

    protected $guarded = ['id'];

    public const UPDATED_AT = null;
}
