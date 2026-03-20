<?php

namespace App\Jobs;

use App\Models\MtAccount;
use Illuminate\Bus\Queueable;
use App\Models\AppAvailableGroup;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Traits\TracksJobMemory;

class MigrationMtGroup implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    private $fromMtGroup;

    private $toMtGroup;

    private $options;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($request)
    {
        $this->fromMtGroup = $request->from_mt_group_id;

        $this->toMtGroup = $request->to_mt_group_id;

        $this->options = $request->options;

        $this->onQueue((string) config('queue.queues_names.web.long_run'));
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $this->startMemoryTracking();
        $accounts = MtAccount::query()
            ->whereIn('mt_group_id', (array) $this->fromMtGroup)
            ->get();
        $this->logMemoryCheckpoint('after loading mt accounts', $accounts->count());

        foreach ($accounts as $a) {
            $a->mt_group_id = $this->toMtGroup;
            $a->save();
        }

        if ($this->options) {
            $appAvailableGroup = AppAvailableGroup::query()->whereIn('mt_group_id', (array) $this->fromMtGroup);

            if ($this->options == 'migrate') {
                $accounts = $appAvailableGroup->get();
                $this->logMemoryCheckpoint('after loading available groups', $accounts->count());
                foreach ($accounts as $a) {
                    $a->mt_group_id = $this->toMtGroup;
                    $a->save();
                }
            } elseif ($this->options == 'delete') {
                $appAvailableGroup->delete();
            }
        }
        $this->stopMemoryTracking();
    }
}
