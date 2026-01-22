<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewAssignedUser extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $users;

    public $lang;

    public $user_name;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($users, $lang = 'en')
    {
        $this->users = $users;
        $this->subject = trans('emails.new_assigned_application', [], $lang);
        $this->lang = $lang;

        $this->source = source_host();

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.notifications.new_assigned_user');
    }
}
