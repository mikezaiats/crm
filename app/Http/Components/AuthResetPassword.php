<?php

namespace App\Http\Components;

use App\Models\User;
use Livewire\Component;

use Illuminate\Http\Request;
use App\Rules\StrongPassword;
use App\Traits\LivewireComponent;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Session;

class AuthResetPassword extends Component
{
    use LivewireComponent;

    public $email;

    public $password;

    public $token;

    public $password_confirmation;

    public $user = null;

    public $display_fields = true;

    public function mount()
    {
        $this->user = User::query()
            ->with(['restriction'])
            ->where('email', $this->email)
            ->first();
    }

    public function rules()
    {
        return [
            'token' => 'required',
            'email' => 'required|email:rfc,spoof,filter|max:191',
            'password' => [
                'required',
                'confirmed',
                'min:8',
                new StrongPassword($this->user)
            ],
            'password_confirmation' => ['required'],
        ];
    }

    public function submit(Request $request)
    {
        $this->validate();

        $user = $this->user;

        if ($user) {
            if (!$user->isIpAllowed($user->restriction) || ($user->restriction && !$user->isActionAllowed($user->restriction, 'login'))) {
                return back()->with('status', trans('auth.action_not_allowed'));
            }

            // check if the old password is the same as the new password
            if (Hash::check($this->password, $user->password)) {
                $this->addError('password', __('content.your_new_password_must_be_different_from_current_password'));

                $this->resetExcept('email');

                return back();
            }
        }

        // here we will attempt to reset the user's password. if it is successful we
        // will update the password on an actual user model and persist it to the
        // database. otherwise we will parse the error and return the response.
        $response = $this->broker()->reset(
            $this->credentials(),
            function ($user, $password) {
                $this->resetPassword($user, $password);
            }
        );

        // add to the password history
        $newPassword = Hash::make($this->password);

        $user?->passwords()?->create([
            'password' => $newPassword,
        ]);

        $this->resetInputFields();

        // if the password was successfully reset, we will redirect the user back to
        // the application's home authenticated view. if there is an error we can
        // redirect them back to where they came from with their error message.
        return $response == Password::PASSWORD_RESET
            ? $this->sendResetResponse($request, $response)
            : $this->sendResetFailedResponse($request, $response);
    }

    public function render()
    {
        return view('components.auth-reset-password');
    }

    public function redirectPath()
    {
        return route('dashboard');
    }

    public function broker()
    {
        return Password::broker();
    }

    protected function resetPassword($user, $password)
    {
        $user->password = Hash::make($password);
        $user->save();

        event(new PasswordReset($user));

        if ($user->isMobileReferral()) {
            $this->display_fields = false;
        } else {
            $this->guard()->login($user);
        }
    }

    protected function sendResetResponse(Request $request, $response)
    {
        if ($request->wantsJson()) {
            return new JsonResponse(['message' => trans($response)], 200);
        }

        if (!$this->user?->isMobileReferral()) {
            return redirect($this->redirectPath());
        }

        Session::flash('status', trans('auth.reset_password_successfully_changed'));
    }

    protected function sendResetFailedResponse(Request $request, $response)
    {
        if ($request->wantsJson()) {
            throw ValidationException::withMessages([
                'email' => [trans($response)],
            ]);
        }

        return back()->with('status', trans($response));
    }

    protected function guard()
    {
        return auth()->guard();
    }

    private function credentials()
    {
        return [
            'email' => $this->email,
            'password' => $this->password,
            'password_confirmation' => $this->password_confirmation,
            'token' => $this->token,
        ];
    }
}
