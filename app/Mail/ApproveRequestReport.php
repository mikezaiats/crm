<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ApproveRequestReport extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $order;

    public $report_link;

    public $lang;

    public $source;

    public $comment;

    public function __construct($userObj, $order, $report_link, $lang = 'en', $comment = '')
    {
        $this->subject = trans('emails.approve_request_report', [], $lang);

        $this->lang = $lang;

        $this->source = source_host($userObj->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->comment = $comment;

        $this->user_name = $userObj->getUserHolderName();

        $this->order = $order;

        $this->report_link = $report_link;
    }

    public function build()
    {
        return $this->view('emails.admin.approve_request_report');
    }
}
