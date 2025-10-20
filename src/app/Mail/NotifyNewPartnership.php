<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifyNewPartnership extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $lang;

    public $source;

    public $img_source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(protected $user, $lang = 'en')
    {
        $this->lang = $lang;
        $this->subject = trans('emails.new_partnership_with', [], $this->lang);

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $http = config('app.https_status') ? 'https' : 'http';
        $img_source = $this->user->application->affiliateWebsite->name;
        $this->img_source = $http . '://' . $img_source;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.notifications.notify_new_partnership');
    }
}
