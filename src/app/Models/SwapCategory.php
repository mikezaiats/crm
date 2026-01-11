<?php

namespace App\Models;

use App\Models\Scopes\SwapCategoryScopes;

use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class SwapCategory extends TranslationModel
{
    use SoftDeletes;
    use SwapCategoryScopes;
    use IngotTrait;
    use TimezoneAware;
    use ActivityLog;

    public static $SWAP_TYPES = [
        self::SWAP_TYPE_PERCENTAGE_VALUE => self::SWAP_TYPE_PERCENTAGE_LABEL,
        self::SWAP_TYPE_POINTS_VALUE => self::SWAP_TYPE_POINTS_LABEL,
    ];

    public const SWAP_TYPE_PERCENTAGE_VALUE = 1;

    public const SWAP_TYPE_POINTS_VALUE = 2;

    public const SWAP_TYPE_PERCENTAGE_LABEL = 'percentage';

    public const SWAP_TYPE_POINTS_LABEL = 'points';

    protected $guarded = ['id'];

    protected $translatable = [
        'name',
        'notes',
        'limit_notes',
    ];

    public static $types = [
        'swap-free' => 'Swaps and Rollover',
        'swap-fee' => 'Swap-Free Limit and Fee',
    ];

    protected $casts = [
        'types' => 'array',
    ];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($category) {
            $category->swapData()->delete();
        });
    }

    public function swapData()
    {
        return $this->hasMany(Swap::class);
    }

    public function productCategory()
    {
        return $this->belongsTo(ProductCategory::class);
    }
}
