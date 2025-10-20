<?php

namespace App\Observers;

use App\Models\FlagType;
use App\Models\FlagTypeLog;

class FlagTypeObserver
{
    public function saved(FlagType $flagType)
    {
        if ($flagType->isDirty()) {
            FlagTypeLog::query()->create([
                'admin_user_id' => auth()->id(),
                'flag_type_id' => $flagType->id,
                'title' => $flagType->title,
                'comment' => $flagType->comment,
                'model_type' => $flagType->model_type,
                'model_id' => $flagType->model_id,
                'attachment' => $flagType->attachment,
                'color' => $flagType->color,
            ]);
        }
    }
}
