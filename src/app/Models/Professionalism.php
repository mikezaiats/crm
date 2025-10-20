<?php

namespace App\Models;

use App\Models\Scopes\ProfessionalismScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Professionalism extends TranslationModel
{
    use HasFactory;
    use ProfessionalismScopes;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public static $titles = [
        1 => [
            // australia
            'employed' => [
                'business_facility_name' => [
                    'type' => 'text',
                    'name' => 'business_facility_name',
                    'is_required' => false,
                ],
                'business_address' => [
                    'type' => 'text',
                    'name' => 'business_address',
                    'is_required' => false,
                ],
            ],
            'freelancer' => [
                'business_facility_name' => [
                    'type' => 'text',
                    'name' => 'business_facility_name',
                    'is_required' => false,
                ],
                'business_address' => [
                    'type' => 'text',
                    'name' => 'business_address',
                    'is_required' => false,
                ],
            ],
            'business_owner' => [
                'business_sector' => [
                    'type' => 'dorpdown',
                    'name' => 'business_sector',
                    'is_required' => true,
                ],
                'job_title' => [
                    'type' => 'text',
                    'name' => 'job_title',
                    'is_required' => true,
                ],
                'business_facility_name' => [
                    'type' => 'text',
                    'name' => 'business_facility_name',
                    'is_required' => true,

                ],
                'business_nature' => [
                    'type' => 'text',
                    'name' => 'business_nature',
                    'is_required' => true,

                ],
                'business_country' => [
                    'type' => 'dorpdown',
                    'name' => 'business_country',
                    'is_required' => true,
                ],
                'business_province_id' => [
                    'type' => 'dorpdown',
                    'name' => 'business_province_id',
                    'is_required' => true,
                ],
                'business_city' => [
                    'type' => 'text',
                    'name' => 'business_city',
                    'is_required' => true,
                ],
                'business_address' => [
                    'type' => 'text',
                    'name' => 'business_address',
                    'is_required' => true,
                ],
            ],
            'retired' => [],
            'student' => [],
            'unemployed' => [],
        ],
        2 => [
            // jordan
            'employed' => [
                'business_sector' => [
                    'type' => 'dorpdown',
                    'name' => 'business_sector',
                    'is_required' => true,
                ],
                'job_title' => [
                    'type' => 'text',
                    'name' => 'job_title',
                    'is_required' => true,
                ],
                'business_facility_name' => [
                    'type' => 'text',
                    'name' => 'business_facility_name',
                    'is_required' => true,

                ],
                'business_nature' => [
                    'type' => 'text',
                    'name' => 'business_nature',
                    'is_required' => true,

                ],
                'business_country' => [
                    'type' => 'dorpdown',
                    'name' => 'business_country',
                    'is_required' => true,
                ],
                'business_province_id' => [
                    'type' => 'dorpdown',
                    'name' => 'business_province_id',
                    'is_required' => true,
                    'placeholder' => 'business_province_placeholder',
                ],
                'business_city' => [
                    'type' => 'text',
                    'name' => 'business_city',
                    'is_required' => true,
                    'placeholder' => 'business_city_placeholder',
                ],
                'business_address' => [
                    'type' => 'text',
                    'name' => 'business_address',
                    'is_required' => true,
                ],
            ],
            'freelancer' => [
                'business_sector' => [
                    'type' => 'dorpdown',
                    'name' => 'business_sector',
                    'is_required' => true,
                ],
                'business_nature' => [
                    'type' => 'text',
                    'name' => 'business_nature',
                    'is_required' => false,
                ],
            ],
            'retired' => [
                'business_sector' => [
                    'type' => 'dorpdown',
                    'name' => 'previous_former_labor_sector',
                    'is_required' => true,
                ],
                'job_title' => [
                    'type' => 'text',
                    'name' => 'previous_job_title',
                    'is_required' => true,
                ],
                'business_facility_name' => [
                    'type' => 'text',
                    'name' => 'previous_business_facility_name',
                    'is_required' => true,
                ],
                'business_nature' => [
                    'type' => 'text',
                    'name' => 'previous_business_nature',
                    'is_required' => true,
                ],
                'business_country' => [
                    'type' => 'dorpdown',
                    'name' => 'previous_business_country',
                    'is_required' => true,
                ],
                'business_province_id' => [
                    'type' => 'dorpdown',
                    'name' => 'previous_business_province_id',
                    'is_required' => true,
                    'placeholder' => 'business_province_placeholder',
                ],
                'business_city' => [
                    'type' => 'text',
                    'name' => 'previous_business_city',
                    'is_required' => true,
                    'placeholder' => 'business_city_placeholder',
                ],
                'business_address' => [
                    'type' => 'text',
                    'name' => 'previous_business_address',
                    'is_required' => true,
                ],
            ],
            'student' => [
                'educational_major' => [
                    'type' => 'text',
                    'name' => 'specialization',
                    'is_required' => true,
                ],
                'business_facility_name' => [
                    'type' => 'text',
                    'name' => 'institution_name',
                    'is_required' => true,
                ],
            ],
            'unemployed' => [],
            'business_owner' => [
                'business_sector' => [
                    'type' => 'dorpdown',
                    'name' => 'business_sector',
                    'is_required' => true,
                ],
                'job_title' => [
                    'type' => 'text',
                    'name' => 'job_title',
                    'is_required' => true,
                ],
                'business_facility_name' => [
                    'type' => 'text',
                    'name' => 'business_facility_name',
                    'is_required' => true,

                ],
                'business_nature' => [
                    'type' => 'text',
                    'name' => 'business_nature',
                    'is_required' => true,

                ],
                'business_country' => [
                    'type' => 'dorpdown',
                    'name' => 'business_country',
                    'is_required' => true,
                ],
                'business_province_id' => [
                    'type' => 'dorpdown',
                    'name' => 'business_province_id',
                    'is_required' => true,
                    'placeholder' => 'business_province_placeholder',
                ],
                'business_city' => [
                    'type' => 'text',
                    'name' => 'business_city',
                    'is_required' => true,
                    'placeholder' => 'business_city_placeholder',
                ],
                'business_address' => [
                    'type' => 'text',
                    'name' => 'business_address',
                    'is_required' => true,
                ],
            ],
        ],
        3 => [
            // sv

        ],
        4 => [
            // africa
            'employed' => [
                'business_sector' => [
                    'type' => 'dorpdown',
                    'name' => 'business_sector',
                    'is_required' => true,
                ],
            ],
            'freelancer' => [
                'business_sector' => [
                    'type' => 'dorpdown',
                    'name' => 'business_sector',
                    'is_required' => true,
                ],
            ],
            'student' => [],
            'unemployed' => [],
            'self_employed' => [
                'business_sector' => [
                    'type' => 'dorpdown',
                    'name' => 'business_sector',
                    'is_required' => true,
                ]
            ],
        ],
        5 => []
    ];

    protected $guarded = ['id'];

    protected $translatable = ['name'];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($prof) {
            $prof->userExtras()->update(['professionalism_id' => null]);
        });
    }

    public static function getProfessionalisms()
    {
        return self::getTranslatedContent(self::all(), session('locale'));
    }

    public function userExtras()
    {
        return $this->hasMany(UserExtra::class);
    }
}
