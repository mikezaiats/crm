<?php

namespace App\Http\Components;

use Livewire\Component;
use App\Jobs\MailingJob;
use App\Rules\StrongPassword;
use App\Traits\LivewireComponent;
use Illuminate\Support\Facades\Hash;
use App\Mail\ChangePasswordNotifyClient;
use App\Mail\ChangePasswordReminderClient;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;

class AuthChangePassword extends Component
{
    use LivewireComponent;
    use SendsPasswordResetEmails;

    public $password;

    public $password_confirmation;

    public function rules()
    {
        return [
            'password' => [
                'required',
                'min:8',
                'confirmed',
                new StrongPassword()
            ],
            'password_confirmation' => ['required'],
        ];
    }

    public function submit()
    {
        $this->validate();

        $user = auth()->user();

        if (Hash::check($this->password, $user->password)) {
            $this->addError('password', __('content.your_new_password_must_be_different_from_current_password'));

            $this->reset();

            return back();
        }

        $newPassword = Hash::make($this->password);

        $user->passwords()->create([
            'password' => $newPassword,
        ]);

        // forget password_expired session
        session()->forget('password_expired');

        $user->update([
            'password' => $newPassword,
        ]);

        $this->resetErrorBag();

        $this->resetValidation();

        $this->reset();

        session()->flash('success', __('content.your_password_has_been_changed_successfully'));

        dispatch(new MailingJob($user->getRawOriginal('email'), new ChangePasswordNotifyClient($user)));

        return redirect()->route('dashboard')->with('success', __('content.your_password_has_been_changed_successfully'));
    }

    public function render()
    {
        return view('components.auth-change-password');
    }

    public function skip()
    {
        $this->resetInputFields();

        session()->put('skip_change_password', true);

        $user = auth()->user();

        dispatch(new MailingJob($user->getRawOriginal('email'), new ChangePasswordReminderClient($user)));

        return redirect()->route('dashboard');
    }
}
