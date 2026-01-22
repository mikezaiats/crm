<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin Builder
 */
class UserPreference extends Model
{
    use SoftDeletes;

    public const DAILY_NEWS = 'daily_newsletter';

    public const PROMOTIONS = 'promotions';

    public const EVENTS = 'events';

    public const OUR_NEWS = 'our_news';

    public const SubscriptionKeys = [
        self::DAILY_NEWS,
        self::PROMOTIONS,
        self::EVENTS,
        self::OUR_NEWS,
    ];

    public $guarded = ['id'];

    protected $casts = [
        'preferences' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
