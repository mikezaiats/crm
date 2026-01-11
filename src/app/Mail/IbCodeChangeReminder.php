<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class IbCodeChangeReminder extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;
    use Dispatchable;

    public $used_count;

    public $max_limit;

    public $lang;

    public $source;

    public $user;

    public $agent;

    public function __construct($agent, $used_count, $max_limit, $user, $lang = 'en')
    {
        $this->subject = trans('emails.ib_code_change_reminder_subject', [], $lang);

        $this->lang = $lang;

        $this->used_count = $used_count;

        $this->max_limit = $max_limit;
        $this->agent = $agent;

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.admin.ib_code_change_reminder');
    }
}
