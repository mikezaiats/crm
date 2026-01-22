<?php

namespace App\Models;

use App\Models\Scopes\DepartmentScopes;

use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Department extends TranslationModel
{
    use SoftDeletes;
    use DepartmentScopes;
    use HasFactory;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $translatable = ['name'];

    public function careers()
    {
        return $this->hasMany(Career::class);
    }
}
