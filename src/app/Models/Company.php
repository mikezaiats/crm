<?php

namespace App\Models;

use App\Models\Scopes\CompanyScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use SoftDeletes;
    use CompanyScopes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($company) {
            $company->companyHoldersOwners()->delete();
        });
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function companyType()
    {
        return $this->belongsTo(CompanyType::class);
    }

    public function companyHoldersOwners()
    {
        return $this->hasMany(CompanyHoldersOwners::class);
    }

    public function companyExtra()
    {
        return $this->hasOne(CompanyExtra::class);
    }

    public function companyManagers()
    {
        return $this->hasMany(CompanyManager::class);
    }

    public function companySignatories()
    {
        return $this->hasMany(CompanyAuthorizedSignatory::class);
    }

    public function companyIndividuals()
    {
        return $this->hasMany(CompanyAuthorizedIndividual::class);
    }

    public function companyDocuments()
    {
        return $this->hasMany(CompanyDocument::class);
    }
}
