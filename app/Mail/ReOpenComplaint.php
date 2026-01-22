<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReOpenComplaint extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $complaint_number;

    public $complaint_details;

    public $client_name;

    public $complaint_id;

    public $lang;

    public $complaint_category;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($complaint_number, $complaint_details, $client_name, $complaint_id, $complaint_category, $lang = 'en')
    {
        $this->complaint_number = $complaint_number;
        $this->complaint_details = $complaint_details;
        $this->complaint_id = $complaint_id;
        $this->lang = $lang;
        $this->complaint_category = $complaint_category;
        $this->client_name = $client_name;
        $this->subject = trans('emails.reopen_complaint_number', [], $lang) . ' ' . "($complaint_number)" . ' ' . trans('emails.from') . ' ' . $client_name;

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
        return $this->view('emails.notifications.user_reopen_complaint');
    }
}
