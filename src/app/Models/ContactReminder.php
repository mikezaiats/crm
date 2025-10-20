<?php

namespace App\Models;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactReminder extends Model
{
    use SoftDeletes;
    use TimezoneAware;
    use ActivityLog;

    protected $guarded = ['id'];

    protected $perPage = 50;

    private static $model_name;

    public static function getReminderObject($model)
    {
        $obj = null;

        switch ($model) {
            case 'Application':
                $obj = new Application();

                break;
            case 'Contact':
                $obj = new Contact();

                break;
            case 'ContactRequest':
                $obj = new ContactRequest();

                break;
            case 'InstitutionalContactRequest':
                $obj = new InstitutionalContactRequest();

                break;
        }

        self::$model_name = $model;

        return $obj;
    }

    public function adminApplication()
    {
        return $this->belongsTo(Application::class, 'admin_application_id');
    }

    public function recipientApplication()
    {
        return $this->belongsTo(Application::class, 'recipient_application_id');
    }

    public function userApplication()
    {
        return $this->belongsTo('App\\Models\\' . self::$model_name, 'model_id');
    }

    public function scheduledApplicationsCallRequest()
    {
        return $this->belongsTo(Application::class, 'model_id');
    }

    public function getAdminName()
    {
        return $this->adminApplication?->mainUser?->full_name ?? '-';
    }

    public function getContactName()
    {
        $obj = $this->getReminderObject($this->model);

        if (!empty($obj)) {
            return $obj->getContactName($this);
        }
    }

    public function getContactUrl()
    {
        $obj = $this->getReminderObject($this->model);

        if (!empty($obj)) {
            return $obj->getContactUrl($this);
        }
    }

    public static function getRecipient($model, $model_id)
    {
        $obj = self::getReminderObject($model);

        if (!empty($obj)) {
            return $obj->getRecipient($model_id);
        }
    }
}
