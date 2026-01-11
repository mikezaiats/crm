<?php

namespace App\Mail;

use App\Models\Role;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserInformationUpdated extends Mailable
{
    use Queueable;
    use SerializesModels;

    public $user;

    public $lang;

    public $source;

    public $isClientRequest;

    public $authUserRole;

    public function __construct($userObj, $authUser, $lang = 'en')
    {
        $this->user = $userObj;
        $this->subject = trans('emails.new_information_updated', [], $lang);
        $this->lang = $lang;
        $this->isClientRequest = in_array($authUser?->role?->name, Role::$client_roles);
        $this->authUserRole = $authUser?->role?->display_name;
        $this->source = source_host($userObj->application->getLeadSource());

        $this->metadata = [
            'source' => $this->source,
        ];
    }

    public function build()
    {
        return $this->view('emails.notifications.user_update_information');
    }
}
