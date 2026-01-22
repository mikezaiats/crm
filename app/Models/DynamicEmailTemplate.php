<?php

namespace App\Models;

use App\Models\Scopes\DynamicEmailTemplateScopes;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class DynamicEmailTemplate extends TranslationModel
{
    use HasFactory;
    use DynamicEmailTemplateScopes;
    use SoftDeletes;

    protected $translatable = ['banner_id'];

    protected $guarded = ['id'];

    protected $attributes = [
        'status' => 1,
    ];

    public function contents()
    {
        return $this->hasMany(DynamicEmailContent::class);
    }
}
