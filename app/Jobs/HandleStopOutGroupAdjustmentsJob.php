<?php

namespace App\Jobs;

use App\Helpers\DocumentHelper;
use App\Mail\StopOutLevelChangedMail;
use App\MetaTrader\MetaTrader5;
use App\Models\InternalEvent;
use App\Models\MtGroup;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use App\Traits\TracksJobMemory;

class HandleStopOutGroupAdjustmentsJob extends MailingJob implements ShouldQueue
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
        protected $userObj,
        protected $mtAccounts = null,
        protected $changeMtGroups = true,
        protected $requestStatus = null,
        protected $comment = null
    ) {
        $this->lang = $userObj?->language->abbreviation ?? 'en';

        $this->onQueue(config('queue.queues_names.web.notify'));
    }

    public function handle(): void
    {
        $this->startMemoryTracking();
        try {
            if ($this->changeMtGroups) {
                if (empty($this->mtAccounts)) {
                    return;
                }

                $changedLogins = collect($this->mtAccounts)
                    ->map(fn ($account) => $this->changeMtGroup($account))
                    ->filter()
                    ->values()
                    ->all();

                if (empty($changedLogins)) {
                    return;
                }
            }

            $signedForms = DocumentHelper::getUserSignedForms(
                user: $this->userObj,
                websiteId: $this->userObj?->application?->affiliate_website_id,
                locale: $this->lang,
                formKeys: ['stop-out-five-percent']
            );

            $mailer = new StopOutLevelChangedMail(
                user: $this->userObj,
                changedLogins: $changedLogins ?? null,
                requestStatus: $this->requestStatus,
                comment: $this->comment,
                lang: $this->lang
            );

            $mailerWithAttachments = DocumentHelper::addPDFAttachments($mailer, $signedForms);

            Mail::to($this->userObj->email)
                ->locale($this->lang)
                ->send($mailerWithAttachments);

            $this->storeLegalFormsTemporarily($signedForms);
        } finally {
            $this->stopMemoryTracking();
        }
    }

    /**
     * Attempts to change the MT group for a given account.
     */
    private function changeMtGroup($mtAccount): int|false
    {
        $mtAccount->loadMissing('mtGroup');

        $oldGroup = $mtAccount->mtGroup;

        $newGroupName = InternalEvent::CHANGE_STOP_OUT_ELIGIBLE_GROUPS_AUTOMATIC[$oldGroup->name] ?? null;
        if (!$newGroupName) {
            return false;
        }

        $newGroupObj = MtGroup::query()->where('name', $newGroupName)->first();
        if (!$newGroupObj) {
            return false;
        }

        $metaTrader = new MetaTrader5();
        $response = $metaTrader->updateAccountInformation([
            'login' => $mtAccount->login,
            'group' => $newGroupName,
        ], $oldGroup);

        $status = json_decode($response, true);

        if (($status['status'] ?? null) === 'success') {
            $mtAccount->mt_group_id = $newGroupObj->id;
            $mtAccount->save();

            return $mtAccount->login;
        }

        return false;
    }

    /**
     * Stores signed legal forms temporarily.
     */
    private function storeLegalFormsTemporarily(?array $signedForms): void
    {
        if (blank($signedForms)) {
            return;
        }

        $originPath = 'storage/signed-legal-forms/' . $this->userObj->application_id;
        foreach ($signedForms as $name => $file) {
            store_temp_file($file, $originPath, $name);
        }

        $tempDir = public_path('legal-forms-temp/signed/' . $this->userObj->application_id);
        if (File::exists($tempDir)) {
            File::deleteDirectory($tempDir);
        }
    }
}
