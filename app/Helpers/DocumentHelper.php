<?php

namespace App\Helpers;

use App\Models\AccountForm;
use App\Models\AppType;
use App\Models\User;
use App\Models\UserExtra;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use TCPDI;
use Throwable;

class DocumentHelper
{
    public static $signed_time;

    public static function getUserSignedForms($user, $websiteId, $locale = 'en', $formKeys = [], $rawFiles = [], $store = false){
        self::$signed_time = now()->format('Y-m-d H:i:s');

        $accountFormsData = AccountForm::getTranslatedContent(AccountForm::getData(new AccountForm(), [
            'where_in_arr' => ['key' => empty($formKeys) && empty($rawFiles) ? static::getRegisterDocumentKeys($user) : (array) $formKeys],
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
        foreach ($accountForms as $fileName => $fileID) {
            $tempFilePath = $tempDirPath . '/' . $fileName . '.pdf';

            $fileContent = Storage::get('storage/account-forms/' . $fileID);
            if (!$fileContent) {
                continue;
            }

            File::put($tempFilePath, $fileContent);

            try {
                $updatedForms[$accountFormsDisplayNames[$fileName]] = static::appendSignatureToPDF($fileName, $tempFilePath, $user, $websiteId, $locale);
            } catch (Throwable $e) {
                Log::error('Failed to append signature to PDF', [
                    'user_id' => $user->id,
                    'file_id' => $fileID,
                    'file_name' => $fileName,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // Process raw files (e.g., promotion terms PDFs)
        foreach ($rawFiles as $displayName => $storagePath) {
            $fileContent = Storage::get($storagePath);
            if (!$fileContent) {
                continue;
            }

            $fileKey = str($displayName)->slug()->toString();
            $tempFilePath = $tempDirPath . '/' . $fileKey . '.pdf';
            File::put($tempFilePath, $fileContent);

            $updatedForms[$displayName] = static::appendSignatureToPDF($fileKey, $tempFilePath, $user, $websiteId, $locale);
        }

        // we only need to update the legal_docs_signed_at on registration with default forms
        if (count($updatedForms) > 0 && empty($formKeys) && empty($rawFiles)) {
            if (!$user->userExtra) {
                $user->userExtra = new UserExtra();
                $user->userExtra->user_id = $user->id;
            }

            $user->userExtra->legal_docs_signed_at = self::$signed_time;
            $user->userExtra->save();
        }

        File::deleteDirectory($tempDirPath);

        if ($store && !blank($updatedForms)) {
            $storagePath = 'storage/signed-legal-forms/' . $user->application_id;
            foreach ($updatedForms as $name => $filePath) {
                if (!File::exists($filePath)) {
                    continue;
                }
                $sanitizedName = preg_replace('/[^\p{L}\p{N}_\-\(\) ]/u', '', $name);
                Storage::put("{$storagePath}/{$sanitizedName}.pdf", File::get($filePath));
            }
        }

        return $updatedForms;
    }

    public static function getRegisterDocumentKeys($user)
    {
        $websiteId = $user->application?->affiliate_website_id;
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
                ],
                default => [],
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
                    'order-execution-policy'
                ],
                2 => [ // jsc
                    'privacy-policy',
                    'terms-and-conditions',
                    'financial-brokerage-agreement-for-foreign-exchanges',
                    'annex-1-online-trading-agreement',
                    'annex-2-smart-applications-usage-agreement',
                    'annex-3-fees',
                    'annex-no-4-client-right-to-submit-a-complaint',
                    'annex-no-5-prohibited-activities-and-practices',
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

    private static function appendSignatureToPDF($fileName, $filePath, User $user, $websiteId, $locale): string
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
        $outputDir = public_path('legal-forms-temp/signed') . '/' . $user->application_id;
        File::ensureDirectoryExists($outputDir, 0775, true);

        $outputPath = "{$outputDir}/{$fileName}.pdf";
        $pdf->Output($outputPath, 'F');
        $pdf->Close();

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
     * @param  array<string, string>  $attachmentPaths
     */
    public static function addPDFAttachments($email, array $attachmentPaths)
    {
        foreach ($attachmentPaths as $name => $path) {
            $email->attach($path, ['as' => "$name.pdf", 'mime' => 'application/pdf']);
        }

        return $email;
    }
}
