<?php

namespace App\Models;

use App\Models\Scopes\AffiliateWebsiteConfigKeyScopes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;

class AffiliateWebsiteConfigKey extends Model
{
    use HasFactory;
    use AffiliateWebsiteConfigKeyScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public const NEW_INPUT_TYPES = [
        'field-text-field' => 'text',
        'field-number' => 'number',
        'field-date' => 'date',
        'field-color' => 'color',
        'field-file' => 'file',
        'field-password' => 'password',
        'filed-phone' => 'phone',
        'filed-time' => 'time',
        'filed-textarea' => 'textarea',
        'filed-wysiwyg' => 'wysiwyg',
        'field-checkbox' => 'checkbox',
        'field-radio' => 'radio',
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'is_public' => 'boolean'
    ];

    protected $perPage = 50;

    public function affiliateWebsites(): BelongsToMany
    {
        return $this->belongsToMany(
            AffiliateWebsite::class,
            'affiliate_website_has_config_keys',
            'key_id',
            'affiliate_website_id'
        )->withPivot(['value']);
    }
}
