<?php

namespace App\Jobs;

use App\Helpers\DocumentHelper;
use App\Mail\YourAcceptanceOfLegalDocumentUpdate;
use App\Models\AccountFormVersion;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class SendTheNewLegalDocumentWhenAcceptChangesJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public User               $user,
        public AccountFormVersion $accountFormVersion
    ) {
        $this->onQueue(config('queue.connections.database.queue_notify'));
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $signedForms = DocumentHelper::getUserSignedForms(
            user: $this->user,
            websiteId: $this->user->application->affiliate_website_id,
            locale: $this->accountFormVersion->language,
            formKeys: $this->accountFormVersion->accountForm->key
        );

        $userLocale = $this->user->language->abbreviation ?? 'en';

        Mail::to($this->user->email)
            ->locale($userLocale)
            ->send(new YourAcceptanceOfLegalDocumentUpdate(
                user: $this->user,
                accountFormVersion: $this->accountFormVersion,
                signedForms: $signedForms
            ));

        $this->storeSignedDocuments($signedForms);
    }

    /**
     * Store signed documents in user-documents directory with version in filename.
     *
     * @param array<string, string> $signedForms
     */
    protected function storeSignedDocuments(array $signedForms): void
    {
        if (blank($signedForms)) {
            return;
        }

        $versionNumber = $this->accountFormVersion->version_number;

        $applicationId = $this->user->application_id;
        $accountFormName = $this->accountFormVersion->accountForm->name;
        $documentName = "{$accountFormName} ( $versionNumber )";
        $storagePath = "storage/signed-legal-forms/{$applicationId}";

        foreach ($signedForms as $filePath) {
            if (!File::exists($filePath)) {
                continue;
            }

            $fileContent = File::get($filePath);
            $sanitizedName = preg_replace('/[^a-zA-Z0-9_\-\(\) ]/', '', $documentName);
            $extension = File::extension($filePath);
            $fileName = "{$sanitizedName}.{$extension}";

            Storage::put("{$storagePath}/{$fileName}", $fileContent);
        }

        $tempDir = public_path('legal-forms-temp/signed/' . $applicationId);
        if (File::exists($tempDir)) {
            File::deleteDirectory($tempDir);
        }
    }
}
