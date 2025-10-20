<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CompleteAgentPreApprovedApplication extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $lang;

    public $source;

    public $user;

    public $name;

    public $order;

    public $offer_doc;

    public $comment;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($order, $user, $comment = null, $lang = 'en')
    {
        $this->subject = trans('emails.complete_account_pre_approved_subject', [], $lang);

        $this->lang = $lang;

        $this->comment = $comment;

        $this->order = $order;

        $this->offer_doc = $order->extra_data['offer_path'] ?? false;

        $this->name = $user->getUserHolderName();

        $this->user = $user;

        $this->source = source_host($user->application->getLeadSource());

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
        if ($this->offer_doc) {
            $file = asset('storage/offers/' . $this->offer_doc);
            $this->attach($file, [
                'as' => $this->offer_doc
            ]);
        }

        return $this->view('emails.members.agent_complete_account_pre_approved');
    }
}
