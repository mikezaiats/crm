<?php

namespace App\Mail;

use App\Models\RegulationEntity;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ChangePasswordReminderClient extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $lang;

    public $user_name;

    public $source;

    public $entity;

    public function __construct($user)
    {
        $this->lang = $user->language->abbreviation ?? 'en';

        $this->subject = trans('emails.password_change_reminder', [], $this->lang);

        $source = $user->application->getLeadSource();

        $this->source = source_host($source);

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->user_name = $user->full_name;

        $regulationEntity = RegulationEntity::query()
            ->translated(locale: $this->lang)
            ->find($user->application?->affiliateWebsite?->regulationEntity?->id);

        $this->entity = str($regulationEntity?->name)->replaceLast('.', '');
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.notifications.change_password_reminder');
    }
}
