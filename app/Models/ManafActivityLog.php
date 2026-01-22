<?php

namespace App\Models;

use App\Models\Scopes\ManafActivityLogScopes;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ManafActivityLog extends Model
{
    use HasFactory;
    use ManafActivityLogScopes;

    protected $guarded = ['id'];

    protected $perPage = 50;

    # enums for action column
    public const ACTION_CREATED = 'created';

    public const ACTION_UPDATED = 'updated';

    public const ACTION_DELETED = 'deleted';

    /**
     * Get the owning model.
     */
    public function model()
    {
        return $this->morphTo();
    }

    # helper methods
    public function isCreated(): bool
    {
        return $this->action === self::ACTION_CREATED;
    }

    public function isUpdated(): bool
    {
        return $this->action === self::ACTION_UPDATED;
    }

    public function isDeleted(): bool
    {
        return $this->action === self::ACTION_DELETED;
    }

    # scopes
    # static methods
    public static function logCreated(Model $model)
    {
        self::create([
            'model_type' => get_class($model),
            'model_id' => $model->id,
            'action' => self::ACTION_CREATED,
        ]);
    }

    public static function logUpdated(Model $model)
    {
        self::create([
            'model_type' => get_class($model),
            'model_id' => $model->id,
            'action' => self::ACTION_UPDATED,
        ]);
    }

    public static function logDeleted(Model $model)
    {
        self::create([
            'model_type' => get_class($model),
            'model_id' => $model->id,
            'action' => self::ACTION_DELETED,
        ]);
    }
}
