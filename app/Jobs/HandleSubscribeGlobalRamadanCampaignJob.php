<?php

namespace App\Jobs;

use App\Helpers\DocumentHelper;
use App\Mail\SubscribeGlobalRamadanCampaignMail;
use App\Models\AccountForm;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Traits\TracksJobMemory;

class HandleSubscribeGlobalRamadanCampaignJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    protected $lang;

    public $tries = 3;

    public $backoff = [60, 120, 180];

    public function __construct(
        protected User $userObj,
    ) {
        $this->lang = $userObj?->language->abbreviation ?? 'en';
        $this->onQueue(config('queue.queues_names.web.notify'));
    }

    public function handle(): void
    {
        $this->startMemoryTracking();

        $signedForms = DocumentHelper::getUserSignedForms(
            user: $this->userObj,
            websiteId: $this->userObj?->application?->affiliate_website_id,
            locale: $this->lang,
            formKeys: ['global-ramadan-campaign-agreement-2026', 'global-ramadan-campaign-agreement-2026-2']
        );

        $mailer = new SubscribeGlobalRamadanCampaignMail(
            user: $this->userObj,
            lang: $this->lang
        );

        $mailerWithAttachments = DocumentHelper::addPDFAttachments($mailer, $signedForms);

        Mail::to($this->userObj->email)
            ->locale($this->lang)
            ->send($mailerWithAttachments);

        $this->storeLegalFormsTemporarily($signedForms);

        $this->stopMemoryTracking();
    }

    /**
     * Stores signed legal forms permanently using English form names.
     */
    private function storeLegalFormsTemporarily(?array $signedForms): void
    {
        if (blank($signedForms)) {
            return;
        }

        $englishNames = [];
        if ($this->lang !== 'en') {
            $formKeys = array_map(fn ($filePath) => pathinfo($filePath, PATHINFO_FILENAME), $signedForms);
            $websiteId = (string) $this->userObj->application->affiliate_website_id;
            $countryId = (string) $this->userObj->country_id;

            $englishNames = AccountForm::query()
                ->whereIn('key', $formKeys)
                ->where(function ($query) use ($websiteId) {
                    $query->whereJsonContains('websites', $websiteId)
                        ->orWhereJsonContains('websites', 'all');
                })
                ->where(function ($query) use ($countryId) {
                    $query->whereJsonContains('countries', $countryId)
                        ->orWhereJsonContains('countries', 'all');
                })
                ->pluck('name', 'key')
                ->toArray();
        }

        $storagePath = 'storage/signed-legal-forms/' . $this->userObj->application_id;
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
        }

        $tempDir = public_path('legal-forms-temp/signed/' . $this->userObj->application_id);
        if (File::exists($tempDir)) {
            File::deleteDirectory($tempDir);
        }
    }
}
