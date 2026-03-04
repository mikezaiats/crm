<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Extensions\CustomBuilder;

class BaseModel extends Model
{
    public function newEloquentBuilder($query)
    {
        return new CustomBuilder($query);
    }
}
