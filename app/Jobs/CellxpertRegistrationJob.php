<?php

namespace App\Jobs;

use App\Models\Application;
use Illuminate\Support\Str;
use Illuminate\Bus\Queueable;
use App\Models\Cellxpert\Lead;
use App\Models\Cellxpert\Affiliate;
use App\Models\Cellxpert\Registration;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class CellxpertRegistrationJob implements ShouldQueue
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

        // get affiliate application Id
        $application_id = Affiliate::query()->where('affiliate_id', $this->affiliate_id)->first()?->user_id;
        if ($application_id) {
            // get affiliate app type
            $parent_app = Application::query()->where('id', $application_id)->withAggregate('appType', 'name')->first();
            if ($parent_app) {
                $parent_app_type = $parent_app->app_type_name;

                // remove cxd=, bta= from string
                $this->cxd = str_replace(['cxd=', 'bta='], ['', ''], $this->cxd);

                // if client will register under a CPA affiliate or hybrid
                if (in_array($parent_app_type, ['affiliate', 'hybrid'])) {
                    Lead::createNewLead($this->user, $this->affiliate_id, $this->cxd);
                } else {
                    $cxd = !Str::contains($this->cxd, '_') ? ($this->cxd . '_0') : $this->cxd;
                    Registration::query()->updateOrCreate([
                        'user_id' => $this->user->application_id,
                    ], [
                        'cxd' => $cxd,
                        'affiliate_id' => $this->affiliate_id,
                        'last_modification_date' => now(),
                        'country_iso' => $this->user->country?->country_code,
                        'ip_address' => $this->ip_address,
                    ]);
                }
            }
        }
    }
}
