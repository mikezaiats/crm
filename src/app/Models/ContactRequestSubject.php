<?php

namespace App\Models;

use App\Models\Scopes\ContactRequestSubjectScopes;

use App\Traits\Cacheable;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactRequestSubject extends TranslationModel
{
    use SoftDeletes;
    use ContactRequestSubjectScopes;
    use TimezoneAware;
    use ActivityLog;
    use Cacheable;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $translatable = ['subject'];

    public static $types = [
        'ticket',
        'complaint',
    ];

    protected $casts = [
        'types' => 'array',
    ];

    public static function getContactSubjects()
    {
        return self::getTranslatedContent(self::all('id', 'subject'), session('locale'))->pluck('subject', 'id')->toArray();
    }

    public function emailTagSubType()
    {
        return $this->morphMany(EmailTagSubType::class, 'model_type');
    }

    public function translatedSubject()
    {
        return $this->hasOne(Translation::class, 'object_id')
            ->withDefault([
                'value' => $this->subject,
            ])
            ->where('model_name', class_basename($this))
            ->where('locale', app()->getLocale());
    }

    public function contactRequest()
    {
        return $this->hasMany(ContactRequest::class);
    }
}
