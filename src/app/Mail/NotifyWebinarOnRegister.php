<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyWebinarOnRegister extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $webinars;

    public $user;

    public $lang;

    public $date;

    public $time;

    public $username;

    public $source;

    public function __construct($webinars, $first_name, $source, $lang = 'en')
    {
        $this->webinars = $webinars;

        $this->username = $first_name;

        $this->subject = trans('emails.webinar_notification_on_register', [], $lang);

        $http = config('app.https_status') ? 'https' : 'http';
        $this->source = $http . '://' . $source;

        $this->lang = $lang;
        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.members.notify_webinar_on_register');
    }
}
