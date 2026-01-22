<?php

namespace App\Models;

use App\Models\Scopes\MarketingMaterialScopes;

use App\Traits\IngotTrait;
use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MarketingMaterial extends TranslationModel
{
    use HasFactory;
    use MarketingMaterialScopes;
    use IngotTrait;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $translatable = [
        'file',
    ];

    public function dimension(): BelongsTo
    {
        return $this->belongsTo(MaterialDimension::class, 'material_dimension_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(MaterialCategory::class, 'material_category_id');
    }
}
