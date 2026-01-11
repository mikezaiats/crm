<?php

namespace App\Traits;

use App\Models\User;

trait RedirectsImpersonationUser
{
    public function redirectIfNotAllowed()
    {
        $is_allowed_to_edit = User::canEditWhileImpersonating();

        if ($is_allowed_to_edit
        || !request()->session()->has('original_user_id')
        || is_local_env()) {
            return;
        }

        request()->session()->flash('fail', __('content.you_cannot_perform_this_action_while_impersonating'));

        return redirect()->to(request()->headers->get('referer'));
    }
}
