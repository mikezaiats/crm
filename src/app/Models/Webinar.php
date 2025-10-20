<?php

namespace App\Models;

use App\Models\Scopes\WebinarScopes;

use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Webinar extends TranslationModel
{
    use HasFactory;
    use WebinarScopes;
    use SoftDeletes;
    use IngotTrait;
    use TimezoneAware;
    use ActivityLog;
    use Sluggable;

    public static $statusses = [
        '-1' => 'cancelled',
        '1' => 'active',
        '0' => 'inactive',
    ];

    public static $feedback = [
        '0' => 'poor',
        '1' => 'normal',
        '2' => 'good',
        '3' => 'excellent',
    ];

    protected $appends = ['old_entities', 'old_assignees', 'last'];

    protected $guarded = ['id'];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    protected $translatable = [
        'title',
        'description',
        'influencer_name',
        'speaker_brief',
        'agenda',
    ];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($webinar) {
            $webinar->webinarUsers()->delete();
        });
    }

    public function webinarAssignee()
    {
        return $this->hasMany(WebinarAssignee::class);
    }

    public function assignee()
    {
        return $this->belongsToMany(User::class, 'webinar_assignees', 'webinar_id', 'assignee_id')->withTimestamps();
    }

    public function entities()
    {
        return $this->belongsToMany(RegulationEntity::class, 'webinar_entities', 'webinar_id', 'entity_id')->withTimestamps();
    }

    public function webinarRegulationEntities()
    {
        return $this->hasMany(WebinarEntity::class);
    }

    public function language()
    {
        return $this->belongsTo(Language::class);
    }

    public function webinarUsers()
    {
        return $this->hasMany(WebinarUser::class);
    }

    public function notifyWebinarUsers()
    {
        return $this->hasMany(WebinarUser::class)->where('email_sent', null);
    }

    public function getLastAttribute()
    {
        if ($this->limit && $this->webinar_users_count >= $this->limit) {
            return 1;
        } else {
            return 0;
        }
    }

    public function getOldEntitiesAttribute()
    {
        $this->loadMissing('webinarRegulationEntities');

        return $this->webinarRegulationEntities->pluck('entity_id')->toArray();
    }

    public function getOldAssigneesAttribute()
    {
        $this->loadMissing('webinarAssignee');

        return $this->webinarAssignee->pluck('assignee_id')->toArray();
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title',
            ],
        ];
    }
}
