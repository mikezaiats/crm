<?php

namespace App\Models;

use App\Models\Scopes\MaterialDimensionScopes;

use App\Traits\IngotTrait;
use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MaterialDimension extends Model
{
    use HasFactory;
    use MaterialDimensionScopes;
    use IngotTrait;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    public function getFullDimensionAttribute()
    {
        return "{$this->height} X {$this->width}";
    }
}
