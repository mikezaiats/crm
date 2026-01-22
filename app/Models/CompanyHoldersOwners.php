<?php

namespace App\Models;

use App\Models\Scopes\CompanyHoldersOwnersScopes;
use App\Traits\ActivityLog;
use App\Traits\TimezoneAware;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanyHoldersOwners extends Model
{
    use SoftDeletes;
    use CompanyHoldersOwnersScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function citizenship()
    {
        return $this->belongsTo(Country::class, 'citizenship_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function gender()
    {
        return $this->belongsTo(Gender::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function userDocument()
    {
        return $this->hasMany(CompanyHoldersOwnersDocument::class);
    }

    public function companyHoldersOwnersExtra()
    {
        return $this->hasOne(CompanyHoldersOwnersExtra::class);
    }

    public function temporaryDocuments(): MorphMany
    {
        return $this->morphMany(TemporaryUserDocument::class, 'documentable');
    }

    public static function boot()
    {
        parent::boot();

        static::deleting(static function ($companyHoldersOwner) {
            $companyHoldersOwner->companyHoldersOwnersExtra()?->delete();
            $companyHoldersOwner->userDocument()->delete();
        });
    }
}
