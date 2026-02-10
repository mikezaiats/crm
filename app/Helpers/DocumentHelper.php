<?php

namespace App\Helpers;

use App\Models\User;
use Illuminate\Mail\Mailable;
use TCPDI;
use App\Models\AppType;
use App\Models\UserExtra;
use App\Models\AccountForm;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class DocumentHelper
{
    public static $signed_time;

    public function __construct()
    {
    }

    public static function getUserSignedForms($user, $websiteId, $locale = 'en', $formKeys = [])
    {
        self::$signed_time = now()->format('Y-m-d H:i:s');

        $accountFormsData = AccountForm::getTranslatedContent(AccountForm::getData(new AccountForm(), [
            'where_in_arr' => ['key' => empty($formKeys) ? static::getRegisterDocumentKeys($user) : (array) $formKeys],
            'where_json_contains' => ['countries' => ['all', $user->country_id]],
            'with_relations' => ['translations'],
            'host' => $user->application->affiliateWebsite->name ?? null,
        ]), $locale);

        $accountForms = $accountFormsData->pluck('file', 'key')->toArray();
        $accountFormsDisplayNames = $accountFormsData->pluck('name', 'key')->toArray();

        $tempDirPath = public_path('legal-forms-temp/origin/' . $user->application_id);
        if (!file_exists($tempDirPath)) {
            mkdir($tempDirPath, 0775, true);
        }
        $updatedForms = [];
        foreach ($accountForms as $name => $fileID) {
            $tempFilePath = $tempDirPath . '/' . $name . '.pdf';

            $fileContent = Storage::get('storage/account-forms/' . $fileID);
            if (!$fileContent) {
                continue;
            }

            File::put($tempFilePath, $fileContent);

            $updatedForms[$accountFormsDisplayNames[$name]] = static::appendSignatureToPDF($name, $tempFilePath, $user, $websiteId, $locale);
        }

        // we only need to update the legal_docs_signed_at on registration with default forms
        if (count($updatedForms) > 0 && empty($formKeys)) {
            if (!$user->userExtra) {
                $user->userExtra = new UserExtra();
                $user->userExtra->user_id = $user->id;
            }

            $user->userExtra->legal_docs_signed_at = self::$signed_time;
            $user->userExtra->save();
        }

        File::deleteDirectory($tempDirPath);

        return $updatedForms;
    }

    public static function getRegisterDocumentKeys($user)
    {
        $websiteId = $user->application->affiliate_website_id;
        $appType = $user->application->appType?->name ?? null;

        // partner registration keys
        if (in_array($appType, AppType::$partnerAppTypes)) {
            $keys = match ($appType) {
                'agent', 'hybrid', 'agent-corporate' => [
                    'ib-agreement',
                    'privacy-policy',
                    'terms-and-conditions',
                    'best-execution-policy',
                    'complaint-handling-policy',
                    'client-service-agreement',
                ],
                'referral' => [
                    'referral-agreement',
                    'privacy-policy',
                    'terms-and-conditions',
                    'best-execution-policy',
                    'complaint-handling-policy',
                    'client-service-agreement',
                ],
                'affiliate' => [
                    'cost-per-acquisition-agreement',
                    'privacy-policy',
                    'terms-and-conditions',
                    'best-execution-policy',
                    'complaint-handling-policy',
                    'client-service-agreement',
                ]
            };
        } else {
            // individual registration keys
            $keys = match ($websiteId) {
                1 => [ // australia
                    'privacy-policy',
                    'terms-and-conditions',
                    'client-agreement',
                    'pds',
                    'tmd',
                    'fsg',
                ],
                2 => [ // jsc
                    'privacy-policy',
                    'terms-and-conditions',
                    'financial-brokerage-agreement-for-foreign-exchanges',
                    'annex-1-online-trading-agreement',
                    'annex-2-smart-applications-usage-agreement',
                    'annex-3-fees',
                    'annex-no-4-client-right-to-submit-a-complaint',
                    'limited-power-of-attorney',
                    'risk-warning-disclosure',
                    'guiding-bulletin',
                    'refund-policy',
                    'deposit-and-withdrawal-policy',
                    'website-acceptable-use-policy',
                    'swap-free-account-terms-and-conditions',
                    'complaint-management-policy',
                    'stock-etf-s-and-spot-indices-terms-and-conditions',
                    'order-execution-policy',
                    'dynamic-leverage-terms-and-conditions',
                ],
                3 => [ // global
                    'privacy-policy',
                    'terms-and-conditions',
                    'client-service-agreement',
                    'complaint-handling-policy',
                    'best-execution-policy',
                ],
                4 => [ // africa
                    'privacy-policy',
                    'terms-and-conditions',
                    'client-agreement',
                    'pds',
                    'fsg',
                ],
                5 => [ // cyprus
                    'privacy-policy',
                    'client-agreement',
                    'risk-disclosure-notice',
                    'summary-of-best-execution-policy',
                    'summary-of-conflicts-of-interest-policy',
                ],
                default => []
            };
        }

        if ($appType == AppType::INDIVIDUAL && $user->application->affiliateWebsite->iso == 'africa') {
            $keys = array_merge($keys, [
                'unclaimed-assets-policy',
            ]);
        }

        // Append additional keys for specific cases
        if ($user?->application?->isEligibleForIngotAe()) {
            $keys = array_merge($keys, [
                'client-referral-agreement-ae',
            ]);
        }

        // if the user is eligible for Secure Start
        if ($user?->application?->isEligibleForSecureStart()) {
            $keys = array_merge($keys, [
                'secure-start-by-ingot',
            ]);
        }

        return array_unique($keys);
    }

    private static function appendSignatureToPDF(string $fileName, string $filePath, $user, int $websiteId, string $locale, ?string $outputBaseDir = null): string
    {
        $pdf = new TCPDI();
        $pdf->SetAutoPageBreak(false);

        $pageCount = $pdf->setSourceFile($filePath);

        $fullName = trim("{$user->first_name} {$user->last_name}");

        $isArabic = preg_match('/[\x{0600}-\x{06FF}]/u', $fullName);

        // Set language direction for Arabic names
        if ($isArabic) {
            $pdf->setLanguageArray([
                'a_meta_charset' => 'UTF-8',
                'a_meta_dir' => 'rtl',
                'a_meta_language' => 'fa',
                'w_page' => 'page',
            ]);
        }

        // Determine signature position adjustment
        $xOffset = match (true) {
            $websiteId === 2 => 25,
            $fileName === 'complaint-handling-policy' => 35,
            default => 0,
        };

        for ($page = 1; $page <= $pageCount; $page++) {
            $template = $pdf->importPage($page);
            $size = $pdf->getTemplateSize($template);

            $pdf->AddPage('P', [$size['w'], $size['h']]);
            $pdf->useTemplate($template);

            // Prepare text formatting
            $pdf->SetFont($isArabic ? 'dejavusans' : 'helvetica', 'B', 10);
            $pdf->SetTextColor(0, 0, 0);

            $textWidth = $pdf->GetStringWidth($fullName);
            $yPosition = $size['h'] - 13;

            // Calculate X position based on locale and language direction
            $xPosition = self::calculateSignatureX($size['w'], $textWidth, $locale, $isArabic, $xOffset, $websiteId);

            // Write name
            $pdf->SetXY($xPosition, $yPosition);
            $pdf->Write(0, $fullName);

            // Write date below
            $pdf->SetXY($xPosition, $yPosition + 5);
            $pdf->Write(0, self::$signed_time);
        }

        // Prepare output path
        $outputDir = ($outputBaseDir ?? public_path('legal-forms-temp/signed')) . '/' . $user->application_id;
        File::ensureDirectoryExists($outputDir, 0775, true);

        $outputPath = "{$outputDir}/{$fileName}.pdf";
        $pdf->Output($outputPath, 'F');

        return $outputPath;
    }

    /**
     * Calculate the X coordinate for placing the signature text.
     */
    private static function calculateSignatureX(float $pageWidth, float $textWidth, string $locale, bool $isArabic, int $xOffset, int $websiteId): float
    {
        if ($locale === 'ar') {
            $x = ($pageWidth / 4) - $textWidth - 20 + $xOffset;
            if ($isArabic) {
                $x = ($x / 2) - 20;
                if ($websiteId === 2) {
                    $x -= 70;
                }
            }
        } else {
            $x = (2 * $pageWidth / 3) - $textWidth + 15 + $xOffset;
            if ($isArabic) {
                $x = ($x / 2) - 15;
                if ($websiteId === 2) {
                    $x -= 35;
                }
            }
        }

        return $x;
    }

    /**
     * Sign legal documents, store them permanently, and optionally attach to a Mailable.
     *
     * Supports two modes:
     * 1. AccountForm mode: pass $formKeys to look up and sign account forms.
     * 2. Raw file mode: pass $rawStoragePath and $displayName to sign a standalone PDF.
     *
     * @param User $user
     * @param  int  $websiteId
     * @param  string  $locale
     * @param  string|array  $formKeys
     * @param Mailable|null  $mailable
     * @param  string|null  $rawStoragePath  Storage path to a raw PDF (e.g., 'storage/promotions/hash.pdf')
     * @param  string|null  $displayName  Display name for the stored file when using raw file mode
     * @return array{signed_forms: array<string, string>, mailable: Mailable|null}
     */
    public static function signStoreAndAttach(
        $user,
        int $websiteId,
        string $locale = 'en',
        string|array $formKeys = [],
        $mailable = null,
        ?string $rawStoragePath = null,
        ?string $displayName = null
    ): array {
        if ($rawStoragePath && $displayName) {
            $signedForms = self::signRawFile($user, $websiteId, $locale, $rawStoragePath, $displayName);
        } else {
            $signedForms = self::getUserSignedForms(
                user: $user,
                websiteId: $websiteId,
                locale: $locale,
                formKeys: $formKeys
            );
        }

        if (!blank($signedForms)) {
            $storagePath = 'storage/signed-legal-forms/' . $user->application_id;

            foreach ($signedForms as $name => $filePath) {
                if (!File::exists($filePath)) {
                    continue;
                }

                $fileContent = File::get($filePath);
                $extension = File::extension($filePath);
                $sanitizedName = preg_replace('/[^\p{L}\p{N}_\-\(\) ]/u', '', $name);
                $fileName = "{$sanitizedName}.{$extension}";

                Storage::put("{$storagePath}/{$fileName}", $fileContent);

                // Attach from permanent storage so temp cleanup won't break the mailable
                if ($mailable) {
                    $mailable->attachFromStorage("{$storagePath}/{$fileName}", "{$name}.pdf", [
                        'mime' => 'application/pdf',
                    ]);
                }
            }
        }

        // Clean up temp directories
        $tempDirs = [
            public_path('legal-forms-temp/signed/' . $user->application_id),
            storage_path('app/legal-forms-temp/signed/' . $user->application_id),
        ];

        foreach ($tempDirs as $tempDir) {
            if (File::exists($tempDir)) {
                File::deleteDirectory($tempDir);
            }
        }

        return [
            'signed_forms' => $signedForms,
            'mailable' => $mailable,
        ];
    }

    /**
     * Sign a raw PDF file from storage (not an AccountForm).
     *
     * @param User $user
     * @param  int  $websiteId
     * @param  string  $locale
     * @param  string  $rawStoragePath  Storage path (e.g., 'storage/promotions/hash.pdf')
     * @param  string  $displayName  Display name for the signed document
     * @return array<string, string>
     */
    private static function signRawFile($user, int $websiteId, string $locale, string $rawStoragePath, string $displayName): array
    {
        self::$signed_time = now()->format('Y-m-d H:i:s');

        $fileContent = Storage::get($rawStoragePath);
        if (!$fileContent) {
            return [];
        }

        $tempDirPath = storage_path('app/legal-forms-temp/origin/' . $user->application_id);
        File::ensureDirectoryExists($tempDirPath, 0775, true);

        $fileKey = str($displayName)->slug()->toString();
        $tempFilePath = $tempDirPath . '/' . $fileKey . '.pdf';
        File::put($tempFilePath, $fileContent);

        $signedBaseDir = storage_path('app/legal-forms-temp/signed');
        $signedPath = static::appendSignatureToPDF($fileKey, $tempFilePath, $user, $websiteId, $locale, $signedBaseDir);

        File::deleteDirectory($tempDirPath);

        return [$displayName => $signedPath];
    }

    public static function addPDFAttachments($email, $attachmentPaths)
    {
        foreach ($attachmentPaths as $name => $path) {
            $email->attach($path, ['as' => "$name.pdf", 'mime' => 'application/pdf']);
        }

        return $email;
    }
}
