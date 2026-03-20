<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Traction\Group as TractionGroup;
use App\Traits\TracksJobMemory;

class TRActionHandleGroup implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    public $tries = 3;

    public $backoff = [60, 120, 180];

    public $timeout = 120;

    /**
     * Create a new job instance.
     */
    public function __construct(public $mtGroup)
    {
        $this->onQueue(config('queue.queues_names.web.third_party'));
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->startMemoryTracking();

        $this->mtGroup->loadMissing([
            'tradingServer:id,name',
            'tradingPlatform:id,name',
            'currency:id,code',
        ]);

        // update the traction group
        $tractionData = [
            'name' => $this->mtGroup->name,
            'server' => $this->mtGroup->tradingServer->name,
            'platform' => $this->mtGroup->tradingPlatform->name,
            'company' => 'traction',
        ];

        if ($this->mtGroup->report_to_traction) {
            TractionGroup::query()->updateOrCreate($tractionData, [
                'currency' => $this->mtGroup->currency->code,
            ]);
        } else {
            TractionGroup::query()->where($tractionData)->delete();
        }

        $this->stopMemoryTracking();
    }
}
