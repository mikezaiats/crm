<?php

namespace App\Models;

use App\Models\Scopes\CareerScopes;

use App\Enums\CareerStatusesEnum;
use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Career extends Model
{
    use SoftDeletes;
    use CareerScopes;
    use IngotTrait;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'status' => CareerStatusesEnum::class
    ];

    public function getCountriesAttribute()
    {
        return json_decode($this->countries_ids);
    }

    public function getWebsitesAttribute()
    {
        return json_decode($this->website_ids);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
}
