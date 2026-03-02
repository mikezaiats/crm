<?php

namespace App\Jobs;

use App\Models\Cellxpert\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CellxpertLeadRegisterJob implements ShouldQueue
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
    public function __construct(protected $lead, protected $ip_address)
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

        // move lead to registrations
        Registration::query()->updateOrCreate([
            'user_id' => $this->lead->lead_id,
        ], [
            'cxd' => $this->lead->cxd,
            'affiliate_id' => $this->lead->affiliate_id,
            'registration_date' => date('Y-m-d H:i:s'),
            'last_modification_date' => date('Y-m-d H:i:s'),
            'country_iso' => $this->lead->country_iso,
            'ip_address' => $this->ip_address,
        ]);

        // delete Lead
        $this->lead->delete();
    }
}
