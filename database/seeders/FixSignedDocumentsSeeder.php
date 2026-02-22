<?php

namespace Database\Seeders;

use App\Helpers\DocumentHelper;
use App\Models\AccountForm;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class FixSignedDocumentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::query()
            ->with([
                'userExtra',
                'application.affiliateWebsite',
                'language' ,
                'application.appType',
                'application.appRelation',
                'application.referral',
                'application.mainUser.role',
                'role',
            ])
            ->whereHas('userExtra', function ($query) {
                $query->where('legal_docs_signed_at', '>=', '2025-12-15 00:00:00');
                $query->where('legal_docs_signed_at', '<=', '2025-12-22 23:59:59');
            })
            ->whereHas('language', function ($query) {
                $query->where('abbreviation', 'ar');
            })
            ->get();

        if ($users->isEmpty()) {
            $this->command->alert("No users found with legal_docs_signed_at between 2025-12-15 and 2025-12-18 and language 'ar'. Skipping seeder.");

            return;
        }

        $this->command->info("Found {$users->count()} users to process.");

        foreach ($users as $user) {
            $this->processUser($user);
        }

        $this->command->info('All users processed successfully.');
    }

    protected function processUser(User $user): void
    {
        if (!$user->application) {
            $this->command->warn("User ID: {$user->id} has no application. Skipping.");

            return;
        }

        $lang = $user->language->abbreviation ?? 'en';
        $websiteId = $user->application->affiliate_website_id;

        // Get form keys to pass (prevents updating legal_docs_signed_at timestamp)
        $formKeys = DocumentHelper::getRegisterDocumentKeys($user);

        if (empty($formKeys)) {
            $this->command->warn("User ID: {$user->id} has no form keys. Skipping.");

            return;
        }

        // Generate signed forms without updating legal_docs_signed_at (by passing formKeys)
        $signedForms = DocumentHelper::getUserSignedForms(
            user: $user,
            websiteId: $websiteId,
            locale: $lang,
            formKeys: $formKeys
        );

        if (empty($signedForms)) {
            $this->command->warn("User ID: {$user->id} - No signed forms generated. Skipping.");

            return;
        }

        // Get English names for storage if locale is not English
        $englishNames = [];
        if ($lang !== 'en') {
            $countryId = (string) $user->country_id;

            $englishNames = AccountForm::query()
                ->whereIn('key', $formKeys)
                ->where(function ($query) use ($websiteId) {
                    $query->whereJsonContains('websites', (string) $websiteId)
                        ->orWhereJsonContains('websites', 'all');
                })
                ->where(function ($query) use ($countryId) {
                    $query->whereJsonContains('countries', $countryId)
                        ->orWhereJsonContains('countries', 'all');
                })
                ->pluck('name', 'key')
                ->toArray();
        }

        // Delete existing signed forms for this client (using s3 disk explicitly)
        $storagePath = 'storage/signed-legal-forms/' . $user->application_id;
        $existingFiles = Storage::files($storagePath);

        if (!empty($existingFiles)) {
            Storage::delete($existingFiles);
        }

        // Store new signed forms
        $storedCount = 0;

        foreach ($signedForms as $name => $filePath) {
            if (!File::exists($filePath)) {
                continue;
            }

            $formKey = pathinfo($filePath, PATHINFO_FILENAME);
            $englishName = $englishNames[$formKey] ?? $name;

            $fileContent = File::get($filePath);
            $extension = File::extension($filePath);
            $sanitizedName = preg_replace('/[^\p{L}\p{N}_\-\(\) ]/u', '', "{$englishName}");
            $fileName = "{$sanitizedName}.{$extension}";

            Storage::put("{$storagePath}/{$fileName}", $fileContent);
            $storedCount++;
        }

        // Clean up temp directory
        $tempDir = sys_get_temp_dir() . '/legal-forms-temp/signed/' . $user->application_id;
        if ($tempDir && File::exists($tempDir)) {
            File::deleteDirectory($tempDir);
        }

        $this->command->info("User ID: {$user->id} (App: {$user->application_id}) - Stored {$storedCount} signed documents.");
    }
}
