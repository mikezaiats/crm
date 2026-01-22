<?php

namespace App\Models;

use App\Models\Scopes\DynamicEmailTagScopes;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DynamicEmailTag extends Model
{
    use HasFactory;
    use DynamicEmailTagScopes;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function mailKey()
    {
        return $this->belongsToMany(DynamicEmailKey::class, 'dynamic_email_key_tag', 'tag_id', 'key_id');
    }
}
