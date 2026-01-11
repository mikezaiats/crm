<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanyDocument extends Model
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    public static $document_types = [

        'jo_parent_register_certificate' => 'Parent Register Certificate',
        'jo_parent_concern_certificate' => 'Parent Concern Certificate',
        'jo_parent_incorporation_certificate' => 'Parent Incorporation Certificate',
        'jo_parent_profession_license' => 'Parent Profession License',
        'jo_parent_authorized_dealers' => 'Parent Authorized Dealers',

        'not_jo_parent_register_certificate' => 'Parent Register Certificate',
        'not_jo_parent_concern_certificate' => 'Parent Concern Certificate',
        'good_standing_certificate' => 'Good Standing Certificate',
        'not_jo_parent_incorporation_certificate' => 'Parent Incorporation Certificate',
        'authorized_signatories' => 'Authorized Signatories',

        'subsidiary_register_certificate' => 'Subsidiary Register Certificate',
        'parent_register_certificate' => 'Parent Register Certificate',
        'subsidiary_profession_license' => 'Subsidiary Profession License',
        'subsidiary_authorized_dealers' => 'Subsidiary Authorized Dealers',
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
