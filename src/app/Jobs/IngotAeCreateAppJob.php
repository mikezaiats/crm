<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use App\Models\IngotAe\Registration;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class IngotAeCreateAppJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(protected $app)
    {
        $this->onQueue(config('queue.connections.database.queue_third_party'));
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $app = $this->app;

        if (!$app) {
            return;
        }

        if (is_local_env()) {
            return;
        }

        $app->loadMissing([
            'mainUser.country:id,name',
            'appRelation.closerApplication.mainUser'
        ]);

        $account_manager = $app->appRelation?->closerApplication?->mainUser?->full_name ?? null;

        $mainUser = $app->mainUser;

        Registration::query()->updateOrCreate(
            ['application_id' => $app->id],
            [
                'name' => $mainUser->full_name ?? null,
                'email' => $mainUser->email ?? null,
                'phone' => $mainUser->phone ?? null,
                'country' => $mainUser->country?->name ?? null,
                'account_manager' => $account_manager,
            ]
        );
    }
}
