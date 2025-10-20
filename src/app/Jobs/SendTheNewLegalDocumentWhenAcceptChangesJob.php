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
use Illuminate\Support\Facades\Mail;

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
    }
}
