<?php

namespace App\Jobs;

use App\Helpers\DocumentHelper;
use App\Mail\NotifyJobFailed;
use App\Models\AccountForm;
use App\Models\Role;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use ReflectionException;
use Throwable;

class RegisterWithLegalDocumentsJob extends MailingJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    protected $lang;

    protected $attachLegalForms = false;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(protected $userObj, protected $mailer, protected $bcc = null, protected $appType = null, protected $formKeys = [])
    {
        $this->lang = $userObj?->language?->abbreviation ?? 'en';

        $this->formKeys = $formKeys;

        // if legal docs not signed or you have custom keys to sign
        if (!$userObj->isLegalDocumentsSent() || count($this->formKeys) > 0) {
            $this->attachLegalForms = true;
        }
    }

    /**
     * Execute the job.
     *
     * @return void
     *
     * @throws ReflectionException
     * @throws Exception
     */
    public function handle()
    {
        $signedForms = [];

        // There is no documents for partners from sign up page
        if ($this->attachLegalForms) {
            // get documents for user and sign them
            $signedForms = DocumentHelper::getUserSignedForms(
                user: $this->userObj,
                websiteId: $this->userObj?->application?->affiliate_website_id,
                locale: $this->lang,
                formKeys: $this->formKeys
            );

            // attach legal forms to mail
            $this->mailer = DocumentHelper::addPDFAttachments($this->mailer, $signedForms);
        }

        try {
            Mail::to($this->userObj->email)->locale($this->lang)->bcc($this->bcc)->send($this->mailer);
        } catch (Throwable $e) {
            logger()->error('[RegisterWithLegalDocumentsJob] Mail send failed.', ['user_id' => $this->userObj->id, 'error' => $e->getMessage()]);
        }

        if (!blank($signedForms)) {
            // Get English names for storage only if locale is not English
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
                    logger()->warning('[RegisterWithLegalDocumentsJob] Signed file missing, skipping storage.', ['form_name' => $name, 'path' => $filePath, 'user_id' => $this->userObj->id]);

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
        }

        if ($this->attachLegalForms) {
            $tempDir = sys_get_temp_dir() . '/legal-forms-temp/signed/' . $this->userObj->application_id;
            if ($tempDir && File::exists($tempDir)) {
                File::deleteDirectory($tempDir);
            }
        }
    }

    public function failed(Throwable $exception)
    {
        $compliance = Role::roleAffiliateBased('compliance', $this->userObj?->application?->affiliate_website_id);

        if ($compliance && $compliance->department_email) {
            dispatch(
                new MailingJob(
                    $compliance->department_email,
                    new NotifyJobFailed(
                        exception: $exception,
                        jobName: 'E-Sign Legal Documents',
                    )
                )
            );
        }
    }
}
