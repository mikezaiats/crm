<?php

namespace App\Models;

use App\Models\Scopes\AccountTypeScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccountType extends Model
{
    use SoftDeletes;
    use AccountTypeScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $perPage = 50;

    protected $guarded = ['id'];

    protected static function boot()
    {
        parent::boot();

        self::deleting(function (self $accountType) {
            $accountType->contracts()->delete();
        });
    }

    public function affiliateWebsite(): BelongsTo
    {
        return $this->belongsTo(AffiliateWebsite::class);
    }

    public function contracts(): HasMany
    {
        return $this->hasMany(Contract::class);
    }
}
