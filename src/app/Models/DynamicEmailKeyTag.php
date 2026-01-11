<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DynamicEmailKeyTag extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function keys()
    {
        return $this->belongsToMany(DynamicEmailKey::class, 'dynamic_email_key_tag');
    }
}
