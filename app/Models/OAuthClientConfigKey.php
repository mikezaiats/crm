<?php

namespace App\Models;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @mixin Builder
 */
class OAuthClientConfigKey extends Model
{
    use TimezoneAware;
    use ActivityLog;

    protected $table = 'oauth_client_config_keys';

    protected $guarded = ['id'];

    protected $perPage = 50;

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
        'field-mt-groups-select' => 'mt-groups-select',
    ];

    public const GROUPS = [
        'general' => 'General',
        'meta_trader_dealer' => 'Meta Trader Dealer',
    ];

    public function clients(): BelongsToMany
    {
        return $this->belongsToMany(
            related: OAuthClient::class,
            table: 'oauth_client_configs',
            foreignPivotKey: 'key_id',
            relatedPivotKey: 'oauth_client_id'
        )->withPivot('value');
    }
}
