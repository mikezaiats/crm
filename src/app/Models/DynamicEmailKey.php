<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class DynamicEmailKey extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function content()
    {
        return $this->hasOne(DynamicEmailContent::class, 'mail_key_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(DynamicEmailTag::class, 'dynamic_email_key_tag', 'key_id', 'tag_id');
    }
}
