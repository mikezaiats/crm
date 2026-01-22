<?php

namespace App\Models;

use App\Models\Scopes\MaterialCategoryScopes;

use App\Traits\IngotTrait;
use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MaterialCategory extends TranslationModel
{
    use HasFactory;
    use MaterialCategoryScopes;
    use IngotTrait;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $translatable = [
        'name',
    ];
}
