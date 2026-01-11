<?php

namespace App\Models;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class OAuthClient extends Model
{
    use TimezoneAware;
    use ActivityLog;

    protected $table = 'oauth_clients';

    protected $guarded = ['id'];

    protected $casts = [
        'whitelisted_ips' => 'collection',
    ];

    protected static function boot()
    {
        parent::boot();

        self::deleted(function (self $model) {
            $model->configs()->detach();
            DB::table('oauth_access_tokens')->where('client_id', $model->id)->delete();
        });
    }

    public function configs(): BelongsToMany
    {
        return $this->belongsToMany(
            related: OAuthClientConfigKey::class,
            table: 'oauth_client_configs',
            foreignPivotKey: 'oauth_client_id',
            relatedPivotKey: 'key_id'
        )->withPivot('value');
    }

    public function type(): Attribute
    {
        return Attribute::make(
            get: function (mixed $value, array $attributes) {
                if ($attributes['personal_access_client']) {
                    return __('content.personal_access_client');
                }

                if ($attributes['password_client']) {
                    return __('content.password_client');
                }

                return __('content.third_party');
            },
        );
    }
}
