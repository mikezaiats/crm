<?php

namespace App\Mail;

use App\Libraries\CellxpertApi\Cellxpert;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RegisterCellxpertMigration extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user;

    public $password;

    public $user_name;

    public $source;

    public $cellxpert_link;

    public $lang;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($user, $userName, $userPassword, $lang = 'en')
    {
        $this->subject = trans('emails.cellxpert_migration_subject', [], $lang);

        $this->lang = $lang;

        $this->source = source_host($user->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];

        $this->user = $user;
        $this->user_name = $userName;
        $this->password = $userPassword;
        $this->cellxpert_link = Cellxpert::$login_link;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->view('emails.register.migrate_cellxpert');
    }
}
