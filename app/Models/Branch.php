<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Branch extends TranslationModel
{
    use HasFactory;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $casts = [
        'websites' => 'array',
    ];

    protected $translatable = [
        'name',
    ];

    protected $perPage = 50;

    public function subBranches(): HasMany
    {
        return $this->hasMany(SubBranch::class);
    }

    public function contactDetails(): MorphMany
    {
        return $this->morphMany(ContactBranchDetail::class, 'branch');
    }
}
