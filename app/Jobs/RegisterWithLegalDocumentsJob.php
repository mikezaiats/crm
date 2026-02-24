<?php

namespace App\Jobs;

use App\Helpers\DocumentHelper;
use App\Mail\NotifyJobFailed;
use App\Models\AccountForm;
use App\Models\Role;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Throwable;
use Exception;

class RegisterWithLegalDocumentsJob extends MailingJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    protected $lang;

    protected $attachLegalForms = false;

    public $tries = 1;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(protected $userObj, protected $mailer, protected $bcc = null, protected $appType = null, protected $formKeys = [])
    {
        $this->lang = $userObj?->language?->abbreviation ?? 'en';

        $this->formKeys = $formKeys;

        Log::info('RegisterWithLegalDocumentsJob', [
            'user_id' => $userObj?->id,
        ]);

        Log::info('Job environment check', [
            'sapi' => PHP_SAPI,
            'php' => PHP_VERSION,
            'ext' => [
                'iconv' => extension_loaded('iconv'),
                'zlib' => extension_loaded('zlib'),
                'xml' => extension_loaded('xml'),
                'fileinfo' => extension_loaded('fileinfo'),
                'mbstring' => extension_loaded('mbstring'),
                'gd' => extension_loaded('gd'),
            ],
            'paths' => [
                'public_writable' => is_writable(public_path()),
                'storage_writable' => is_writable(storage_path()),
                'sys_tmp' => sys_get_temp_dir(),
                'sys_tmp_writable' => is_writable(sys_get_temp_dir()),
            ],
        ]);

        // if legal docs not signed or you have custom keys to sign
        if (!$userObj->isLegalDocumentsSent() || count($this->formKeys) > 0) {
            $this->attachLegalForms = true;

            Log::info('Legal documents will be attached to email', [
                'user_id' => $userObj?->id,
                'count' => count($this->formKeys) > 0 ? count($this->formKeys) : 'all docs',
            ]);
        } else {
            Log::info('Legal documents will NOT be attached to email', [
                'user_id' => $userObj?->id,
            ]);
        }
    }

    /**
     * Execute the job.
     *
     * @return void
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

            Log::info('Signed legal documents for user', [
                'user_id' => $this->userObj?->id,
                'mailer' => get_class($this->mailer),
                'count' => count($signedForms),
            ]);

            // attach legal forms to mail
            $this->mailer = DocumentHelper::addPDFAttachments($this->mailer, $signedForms);
        }

        Log::info('Sending email with legal documents', [
            'user_id' => $this->userObj?->id,
            'mailer' => get_class($this->mailer),
            'attachLegalForms' => $this->attachLegalForms,
        ]);

        // send an email with legal documents attached if there are any, otherwise send regular email
        try {
            Mail::to($this->userObj->email)
            ->locale($this->lang)
            ->bcc($this->bcc)
            ->send($this->mailer);
        } catch (Exception $e) {
            Log::error('Error sending email with legal documents', [
                'user_id' => $this->userObj?->id,
                'mailer' => get_class($this->mailer),
                'attachLegalForms' => $this->attachLegalForms,
                'error' => $e->getMessage(),
            ]);
        }

        // store signed legal documents to s3 with English names
        if (!blank($signedForms)) {
            // Get English names for storage only if locale is not English
            Log::info('Preparing to store signed legal documents', [
                'user_id' => $this->userObj?->id,
                'application_id' => $this->userObj?->application_id,
                'locale' => $this->lang,
            ]);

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
        }

        if ($this->attachLegalForms) {
            Log::info('Cleaning up temporary signed legal documents', [
                'user_id' => $this->userObj?->id,
                'application_id' => $this->userObj?->application_id,
            ]);

            $tempDir = public_path('legal-forms-temp/signed/' . $this->userObj->application_id);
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
