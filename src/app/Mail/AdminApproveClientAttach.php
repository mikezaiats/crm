<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminApproveClientAttach extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user;

    public $order;

    public $mam_account;

    public $client_account;

    public $lang;

    public $source;

    public $comment;

    public function __construct($user, $order, $mam_account, $client_account, $lang = 'en', $comment = '')
    {
        $this->user = $user->getUserHolderName();
        $this->order = $order;
        $this->mam_account = $mam_account?->login;
        $this->client_account = $client_account?->login;

        $this->subject = trans('emails.admin_approve_client_attach', [], $lang);

        $this->locale = $lang;

        $this->source = source_host($user->application->getLeadSource());

        $this->comment = $comment;

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.admin.admin_approve_client_attach_request');
    }
}
