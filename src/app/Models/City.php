<?php

namespace App\Models;

use App\Models\Scopes\CityScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class City extends TranslationModel
{
    use SoftDeletes;
    use CityScopes;
    use TimezoneAware;
    use ActivityLog;

    public $timestamps = true;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $translatable = [
        'name',
    ];

    /**
     * @return BelongsTo
     */
    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    /**
     * @param $query
     * @param $name
     * @return mixed
     */
}
