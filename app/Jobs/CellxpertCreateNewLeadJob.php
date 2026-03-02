<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use App\Models\Cellxpert\Lead;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class CellxpertCreateNewLeadJob implements ShouldQueue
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
    public function __construct(protected $user, protected $cxd, protected $affiliate_id, protected $ip_address)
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

        // lead id is application id in ingot database
        $is_registered = Lead::query()->where('lead_id', $this->user->application->id)->exists();
        if (!$is_registered) {
            Lead::query()->updateOrCreate([
                'lead_id' => $this->user->application->id,
            ], [
                'cxd' => $this->cxd,
                'affiliate_id' => $this->affiliate_id,
                'registration_date' => date('Y-m-d H:i:s'),
                'last_modification_date' => date('Y-m-d H:i:s'),
                'country_iso' => $this->user->country?->country_code,
                'ip_address' => $this->ip_address,
            ]);
        }
    }
}
