<?php

namespace App\Http\Components;

use App\Models\User;
use App\Traits\LivewireComponent;

use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class AuthForgotPassword extends Component
{
    use SendsPasswordResetEmails;
    use LivewireComponent;

    public $email;

    public $display_fields = true;

    public function rules()
    {
        return [
            'email' => 'required|email|max:191',
        ];
    }

    public function submit(Request $request)
    {
        $this->validate();

        $currentAffiliateWebsite = site_current();

        // we will send the password reset link to this user once the account not disabled
        // and we have attempted to send the link, we will examine the response then see the message
        // we need to show to the user. finally, we'll send out a proper response.
        $userObj = User::query()
            ->where('email', $this->email)
            ->whereHas('application', function ($q) use ($currentAffiliateWebsite) {
                $q->where('affiliate_website_id', $currentAffiliateWebsite?->id)->orWhereNull('affiliate_website_id');
            })
            ->with(['application.disabledApplication'])
            ->first();

        if (!$userObj) {
            throw ValidationException::withMessages([
                'email' => [trans('auth.email')],
            ]);
        }

        if ($userObj && isset($userObj->application) && $userObj->application->disabledApplication) {
            return back()->with('status', trans('auth.account_disabled'));
        } elseif ($userObj) {
            $response = $this->broker()->sendResetLink(
                $this->credentials()
            );

            return $response == Password::RESET_LINK_SENT
                ? $this->sendResetLinkResponse($request, $response)
                : $this->sendResetLinkFailedResponse($request, $response);
        }

        $this->resetInputFields();

        $this->display_fields = false;

        Session::flash('status', trans('auth.reset_password_email_sent'));
    }

    public function render()
    {
        return view('components.auth-forgot-password');
    }

    private function credentials()
    {
        return [
            'email' => $this->email,
        ];
    }
}
