<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use App\Models\Cellxpert\Account;
use App\Models\Cellxpert\Registration;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class CellxpertCreateMtAccountJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public $tries = 3;

    public $timeout = 120;

    public $backoff = [60, 120, 180];

    /**
     * Create a new job instance.
     */
    public function __construct(protected $account)
    {
        $this->onQueue(config('queue.queues_names.web.third_party'));
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (is_local_env()) {
            return;
        }

        $is_registered = Registration::query()->where('user_id', $this->account->application_id)->exists();
        if ($is_registered) {
            $this->account->loadMissing([
                'mtGroup.tradingPlatform:id,name',
                'mtGroup.tradingServer:id,name',
            ]);

            if ($this->account->mtGroup->account_type == 'real') {
                Account::query()->updateOrCreate([
                    'login' => $this->account?->login,
                    'platform' => $this->account?->mtGroup?->tradingPlatform?->name,
                    'server_name' => $this->account?->mtGroup?->tradingServer?->name,
                    'type' => $this->account?->mtGroup?->account_type,
                ], [
                    'user_id' => $this->account?->application_id,
                ]);
            }
        }
    }
}
