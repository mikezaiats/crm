<?php

namespace App\Jobs;

use App\Models\MtAccount;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Traits\TracksJobMemory;

class UpdateMtAccountInfoJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    protected $data;

    protected $application;

    public $tries = 3;

    public $backoff = [60, 120, 180];

    /**
     * Create a new job instance.
     *
     * @param array $data
     * @param object $user
     */
    public function __construct(array $data, $application)
    {
        $this->data = $data;

        $this->application = $application;

        $this->onQueue(config('queue.queues_names.web.third_party'));
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $this->startMemoryTracking();

        MtAccount::updateMtAccountInfo($this->data, $this->application);

        $this->stopMemoryTracking();
    }
}
