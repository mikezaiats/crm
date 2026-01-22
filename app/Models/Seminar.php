<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Seminar extends TranslationModel
{
    use HasFactory;
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $perPage = 50;

    protected $guarded = ['id'];

    public static $not_attended = '0';

    public $translatable = ['name', 'location', 'agenda'];

    protected $casts = ['deleted_at' => 'datetime'];

    public function seminarUsers()
    {
        return $this->hasMany(SeminarUser::class);
    }

    public function notifySeminarUsers()
    {
        return $this->hasMany(SeminarUser::class)->where('email_sent', null);
    }

    public function affiliateWebsite(): BelongsTo
    {
        return $this->belongsTo(AffiliateWebsite::class);
    }

    public function language(): BelongsTo
    {
        return $this->belongsTo(Language::class);
    }
}
