<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanyAuthorizedIndividual extends Model
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'nationality_id');
    }

    public function individualDocument()
    {
        return $this->hasMany(CompanyAuthorizedIndividualDocument::class);
    }

    public function temporaryDocuments(): MorphMany
    {
        return $this->morphMany(TemporaryUserDocument::class, 'documentable');
    }
}
