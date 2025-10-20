<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SuccessfullyRegisteredRequestCard extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public $lang;

    public $source;

    public $user;

    public function __construct($user, $lang = 'en')
    {
        $this->onQueue(config('queue.connections.database.queue_notify'));

        $this->subject = trans('emails.successfully_registered_request_card', [], $lang);

        $this->lang = $lang;

        $this->user = $user;

        $this->source = source_host($user?->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.admin.successfully_registered_request_card');
    }
}
