<?php

namespace App\Models;

use App\Models\Scopes\ActivityLogScopes;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Spatie\Activitylog\Contracts\Activity as ActivityContract;

class ActivityLog extends Model implements ActivityContract
{
    use ActivityLogScopes;

    protected $connection = 'auditing';

    protected $table = 'activity_log';

    protected $casts = [
        'properties' => 'collection',
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function user()
    {
        return $this->setConnection('mysql')->belongsTo(User::class, 'causer_id');
    }

    public function causer(): MorphTo
    {
        return $this->setConnection('mysql')->morphTo();
    }

    public function subject(): MorphTo
    {
        if (config('activitylog.subject_returns_soft_deleted_models')) {
            return $this->morphTo()->withTrashed();
        }

        return $this->morphTo();
    }

    public function getExtraProperty(string $propertyName, mixed $defaultValue = null): mixed
    {
        return Arr::get($this->properties->toArray(), $propertyName, $defaultValue);
    }

    public function changes(): Collection
    {
        if (!$this->properties instanceof Collection) {
            return new Collection();
        }

        return $this->properties->only(['attributes', 'old']);
    }
}
