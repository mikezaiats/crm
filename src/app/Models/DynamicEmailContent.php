<?php

namespace App\Models;

use App\Models\Scopes\DynamicEmailContentScopes;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class DynamicEmailContent extends TranslationModel
{
    use HasFactory;
    use DynamicEmailContentScopes;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $translatable = ['content', 'subject', 'mjml'];

    public function template()
    {
        return $this->hasOne(DynamicEmailTemplate::class, 'id', 'template_id');
    }

    public function mailKey()
    {
        return $this->hasOne(DynamicEmailKey::class, 'id', 'mail_key_id');
    }
}
