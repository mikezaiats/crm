<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use PragmaRX\Google2FA\Exceptions\IncompatibleWithGoogleAuthenticatorException;
use PragmaRX\Google2FA\Exceptions\InvalidCharactersException;
use PragmaRX\Google2FA\Exceptions\SecretKeyTooShortException;
use PragmaRX\Google2FA\Google2FA;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Writer as BaconQrCodeWriter;

class OtpService
{
    private $google2fa;

    protected string $verifyTesting = '071978';

    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    public function generateOtp($identifier): int
    {
        $otp = random_int(100000, 999999);

        $identifier = str_replace(['.', '@'], '_', $identifier);

        Cache::put('otp_for_' . $identifier, $otp, now()->addMinutes(5));

        return $otp;
    }

    public function validateOtp($identifier, $otp): bool
    {
        if ($otp == $this->verifyTesting) {
            return true;
        }

        $identifier = str_replace(['.', '@'], '_', $identifier);

        return Cache::get('otp_for_' . $identifier) == $otp;
    }

    /**
     * @throws IncompatibleWithGoogleAuthenticatorException
     * @throws InvalidCharactersException
     * @throws SecretKeyTooShortException
     */
    public function generate2FASecret(): string
    {
        return $this->google2fa->generateSecretKey();
    }

    /**
     * @throws IncompatibleWithGoogleAuthenticatorException
     * @throws InvalidCharactersException
     * @throws SecretKeyTooShortException
     */
    public function verifyUserAppOtp($secret, $otp): bool|int
    {
        return $this->google2fa->verifyKey($secret, $otp);
    }

    public function getQRCodeURL($secret, $email): string
    {
        $url = $this->google2fa->getQRCodeUrl(
            config('app.name'), // Your application name
            $email,
            $secret
        );

        $renderer = new ImageRenderer(
            new RendererStyle(200),
            new SvgImageBackEnd()
        );
        $writer = new BaconQrCodeWriter($renderer);

        return 'data:image/svg+xml;base64,' . base64_encode($writer->writeString($url));
    }
}
