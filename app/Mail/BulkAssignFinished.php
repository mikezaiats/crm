<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BulkAssignFinished extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $source;

    public $lang;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($userObj)
    {
        $this->subject = trans('emails.bulk_assign_finished');
        $this->lang = 'en';

        $this->source = source_host($userObj->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    /*add-new-ticket-conversation
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.admin.bulk_assign_finished');
    }
}
