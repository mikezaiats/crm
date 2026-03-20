<?php

namespace App\Jobs;

use App\Models\ActivityLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;
use App\Traits\TracksJobMemory;

class StoreActivityLogJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    public int $tries = 5;

    /** @var array<int, int> */
    public array $backoff = [30, 60, 120, 300, 600];

    public function __construct(public array $attributes)
    {
        $this->onQueue(config('queue.queues_names.web.auditing'));
    }

    public function handle(): void
    {
        $this->startMemoryTracking();
        try {
            ActivityLog::setSavingFromJob(true);

            $activity = new ActivityLog();
            $activity->setRawAttributes($this->attributes);
            $activity->save();
        } catch (Throwable $e) {
            Log::error('StoreActivityLogJob failed: ' . $e->getMessage(), [
                'attributes' => $this->attributes,
                'exception' => $e,
            ]);

            throw $e;
        } finally {
            ActivityLog::setSavingFromJob(false);
            $this->stopMemoryTracking();
        }
    }
}
