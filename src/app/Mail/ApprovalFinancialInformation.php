<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;

use Illuminate\Queue\SerializesModels;

class ApprovalFinancialInformation extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $order;

    public $lang;

    public $source;

    public $user_name;

    public $comment;

    /**
     * Create a new message instance.
     */
    public function __construct($order, $comment, $lang = 'en')
    {
        $this->subject = trans('emails.approval_financial_information', [], $lang);
        $this->lang = $lang;

        $this->user_name = $order->user->full_name;

        $this->comment = $comment;

        $this->source = source_host($order->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.members.approval_financial_information');
    }
}
