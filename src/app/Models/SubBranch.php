<?php

namespace App\Models;

use App\Casts\CoordinatesCast;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class SubBranch extends TranslationModel
{
    use HasFactory;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $translatable = [
        'name',
    ];

    protected $casts = [
        'coordinates' => CoordinatesCast::class,
    ];

    public function mainBranch(): BelongsTo
    {
        return $this->belongsTo(Branch::class, 'branch_id');
    }

    public function contactDetails(): MorphMany
    {
        return $this->morphMany(ContactBranchDetail::class, 'branch');
    }
}
