<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserExtra extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public const RELIGIONS = [
        'islam',
        'christian',
        'other',
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'contact_method' => 'array',
        'interests' => 'array',
    ];

    protected $perPage = 50;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function userTitle()
    {
        return $this->belongsTo(UserTitle::class);
    }

    public function maritalStatus()
    {
        return $this->belongsTo(MaritalStatus::class);
    }

    public function professionalism()
    {
        return $this->belongsTo(Professionalism::class);
    }

    public function jobPosition()
    {
        return $this->belongsTo(JobPosition::class);
    }

    public function businessSector()
    {
        return $this->belongsTo(BusinessSector::class);
    }

    public function placeOfBirth()
    {
        return $this->belongsTo(Country::class, 'place_of_birth');
    }

    public function businessCountry()
    {
        return $this->belongsTo(Country::class, 'business_country_id');
    }

    public function businessProvince()
    {
        return $this->belongsTo(Province::class, 'business_province_id');
    }

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function getEnglishFullNameAttribute()
    {
        return "{$this->first_name_en} {$this->second_name_en} {$this->third_name_en} {$this->last_name_en}";
    }

    public function getArabicFullNameAttribute()
    {
        return "{$this->first_name_ar} {$this->second_name_ar} {$this->third_name_ar} {$this->last_name_ar}";
    }
}
