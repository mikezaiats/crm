<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StopOutLevelChangedMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $name;

    public $login;

    public $lang;

    public $changedLogins;

    public $requestStatus;

    public $source;

    public $comment;

    public function __construct($user, $changedLogins, $requestStatus, $comment = null, $lang = 'en')
    {
        $this->name = $user->getUserHolderName();

        $this->lang = $lang;

        $this->comment = $comment;

        $this->changedLogins = $changedLogins;

        $this->requestStatus = $requestStatus;

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        if ($this->requestStatus === 'pending') {
            $subject = __('emails.stop_out_level_pending_subject', [], $this->lang);
        } else {
            $subject = __('emails.stop_out_level_approved_subject', [], $this->lang);
        }

        return $this->view('emails.members.stop_out_level_changed')
            ->subject($subject)
            ->locale($this->lang);
    }
}
