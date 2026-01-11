<?php

namespace App\Models;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExchangeRate extends Model
{
    use HasFactory;
    use softDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    public function symbol(): BelongsTo
    {
        return $this->belongsTo(Symbol::class);
    }
}
