<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RejectUpdateAccountLeverageCs extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user_name;

    public $comment;

    public $lang;

    public $source;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user_name, $comment, $lang = 'en')
    {
        $this->user_name = $user_name;
        $this->comment = $comment;
        $this->subject = trans('emails.reject_update_levarage_s', [], $lang);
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
        return $this->view('emails.members.reject_update_account_levarage_cs');
    }
}
