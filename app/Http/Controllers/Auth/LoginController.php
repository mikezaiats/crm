<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use App\Models\DisabledApplication;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
     */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');

        $this->redirectTo = route('dashboard');
    }

    /**
     * Show the application's login form.
     *
     * @return \Illuminate\Http\Response
     */
    public function showLoginForm()
    {
        return view('templates.site.auth.login');
    }

    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function logout(Request $request)
    {
        $clonedUserId = session()->get('original_user_id');

        $this->guard()->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        if ($clonedUserId) {
            $userLogin = User::find($clonedUserId);
            if ($userLogin) {
                auth()->login($userLogin);

                return redirect()->route('dashboard');
            }
        }

        return $this->loggedOut($request) ?: redirect()->route('home');
    }

    public function reactivate($token)
    {
        // Find the inactive user by token
        $inactive_user = DisabledApplication::query()->where('token', $token)->first();

        if (!$inactive_user) {
            return redirect('login')->with('status', __('content.expired_token_or_reactivated_account'));
        }

        $token_expired = $inactive_user->token_expires_at->isPast();

        if ($token_expired) {
            return redirect('login')->with('status', __('content.expired_token_or_reactivated_account'));
        }

        $inactive_user->delete();

        // Redirect with a success message
        return redirect('login')->with('status', __('content.successfully_reactivated'));
    }
}
