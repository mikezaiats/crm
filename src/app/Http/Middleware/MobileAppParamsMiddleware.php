<?php

namespace App\Http\Middleware;

use Closure;
use Throwable;
use Laravel\Passport\Token;
use Illuminate\Http\Request;
use Lcobucci\JWT\Configuration;
use Illuminate\Support\Facades\Log;
use Lcobucci\JWT\Signer\Rsa\Sha256;
use Lcobucci\JWT\Signer\Key\InMemory;
use App\Enums\UserPreferencesKeysEnum;
use Symfony\Component\HttpFoundation\Response;
use App\Repositories\Interfaces\UserPreferenceRepositoryInterface;

class MobileAppParamsMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->has('mobileToken') || session()->has('hasMobileToken')) {
            $this->loginUserByToken($request);

            $this->updateUserThemeMode($request);
        }

        return $next($request);
    }

    private function loginUserByToken(Request $request): void
    {
        $token = $request->query('mobileToken');

        if ($token && !session()->has('hasMobileToken')) {
            session()->put('hasMobileToken', true);

            $user = $this->getUserByToken($token);

            if ($user) {
                auth()->login($user);

                $request->merge(['mobileToken' => $token]);
            }
        }
    }

    private function updateUserThemeMode(Request $request): void
    {
        $themeMode = $request->query('theme');

        if ($themeMode) {
            $user = auth()->user();

            if (!$user) {
                return;
            }

            $themePreference = user_preferences(
                key: UserPreferencesKeysEnum::THEME,
                user: $user
            );

            if ($themePreference === $themeMode) {
                return;
            }

            if ($themePreference) {
                $preference = [
                    'theme' => $themeMode
                ];
            } else {
                $preference = [
                    'theme' => 'light',
                ];
            }

            resolve(UserPreferenceRepositoryInterface::class)->updateOrCreateByUser(
                user: $user,
                data: $preference
            );
        }
    }

    private function getUserByToken(?string $token)
    {
        if (is_null($token) || substr_count($token, '.') !== 2) {
            return;
        }

        try {
            $tokenId = Configuration::forSymmetricSigner(new Sha256(), InMemory::plainText('empty', 'empty'))
                ->parser()
                ->parse($token)
                ->claims()
                ->get('jti');

            return Token::find($tokenId)?->user;
        } catch (Throwable $e) {
            Log::channel('api')->warning('Invalid token received: ' . $e->getMessage(), [
                'token' => $token
            ]);

            return;
        }
    }
}
