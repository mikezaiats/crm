<?php

namespace App\Models;

use App\Jobs\StoreActivityLogJob;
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

    /**
     * Guard flag to prevent infinite dispatch loop.
     * When true, save() performs the real Eloquent write (called from StoreActivityLogJob).
     * When false (default), save() dispatches the job instead of writing directly.
     */
    protected static bool $savingFromJob = false;

    public static function setSavingFromJob(bool $value): void
    {
        static::$savingFromJob = $value;
    }

    /**
     * Intercept all activity log writes and queue them via StoreActivityLogJob
     * to decouple the auditing DB from the HTTP request lifecycle.
     *
     * @param  array<string, mixed>  $options
     */
    public function save(array $options = []): bool
    {
        if (static::$savingFromJob) {
            return parent::save($options);
        }

        StoreActivityLogJob::dispatch($this->getAttributes());

        return true;
    }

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
