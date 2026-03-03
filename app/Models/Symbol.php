<?php

namespace App\Models;

use App\Models\Scopes\SymbolScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Symbol extends BaseModel
{
    use HasFactory;
    use SymbolScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function symbolGroup(): BelongsTo
    {
        return $this->belongsTo(SymbolGroup::class, 'symbol_group_id');
    }
}
