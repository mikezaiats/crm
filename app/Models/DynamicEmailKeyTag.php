<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class DynamicEmailKeyTag extends BaseModel
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function keys()
    {
        return $this->belongsToMany(DynamicEmailKey::class, 'dynamic_email_key_tag');
    }
}
