<?php

namespace App\Models;

use App\Models\Scopes\ExpoCampaignScopes;

use App\Traits\TimezoneAware;
use Cviebrock\EloquentSluggable\Sluggable;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ExpoCampaign extends Model
{
    use SoftDeletes;
    use ExpoCampaignScopes;
    use TimezoneAware;
    use ActivityLog;
    use Sluggable;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'name',
            ],
        ];
    }

    public function slots()
    {
        return $this->hasMany(ExpoCampaignSlot::class);
    }
}
