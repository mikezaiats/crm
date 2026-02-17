<?php

namespace App\Http\Controllers;

use App\Models\RegistrationToken;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class VerifyExternalUserController extends Controller
{
    public function verify($hash)
    {
        abort_if(!$hash, 404);

        try {
            $decryptedString = Crypt::decryptString($hash);
            $decryptedArray = explode(':', $decryptedString, 2);

            $email = $decryptedArray[0];
            $password = $decryptedArray[1];

            auth()->attempt(['email' => $email, 'password' => $password]);

            if (auth()->check()) {
                return redirect()->route('dashboard');
            }
        } catch (DecryptException $e) {
            return redirect()->route('login');
        }
    }

    public function verifyToken($token, $type = null)
    {
        try {
            $verify = RegistrationToken::query()
                ->where('token', $token)
                ->with([
                    'user.language:id,abbreviation',
                    'user.application.affiliateWebsite'
                ])
                ->firstOrFail();

            auth()->login($verify->user);

            if (!auth()->check()) {
                throw new Exception('Authentication failed');
            }

            $http = config('app.https_status') ? 'https' : 'http';
            $source = $verify->user->application->getLeadSource();
            $host = $http . '://' . $source;

            $language = $verify->user->language->abbreviation ?? 'en';
            $route = ltrim(route('dashboard', ['type' => $type], false), '/');
            $redirect_url = implode('/', array_filter([$host, $language, $route]));

            $verify->delete();

            return redirect()->to($redirect_url);
        } catch (ModelNotFoundException $e) {
            // Handle the case where the token is not found
            abort(404);
        } catch (Exception $e) {
            // Handle other exceptions
            report_error(['table_name' => 'verify_external_user'], $e);
            abort(500);
        }
    }
}
