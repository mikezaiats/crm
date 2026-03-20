<?php

namespace App\Jobs;

use App\Models\Application;
use App\Models\AppAvailableGroup;
use App\Models\MtGroup;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Traits\TracksJobMemory;

class MigrateAppAvailableGroups implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    private $fromMtGroupId;

    private $toMtGroupId;

    private $options;

    private $agentAppId;

    /**
     * Create a new job instance.
     *
     * @param object $request
     */
    public function __construct($request)
    {
        $this->fromMtGroupId = $request->from_mt_group_id;

        $this->toMtGroupId = $request->to_mt_group_id;

        $this->options = $request->options;

        $this->agentAppId = $request->agent_app_id;

        $this->onQueue((string) config('queue.queues_names.web.long_run'));
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        $this->startMemoryTracking();
        if (in_array($this->options, ['add'])) {
            $this->addGroupsToClients();
        } elseif (in_array($this->options, ['migrate', 'delete'])) {
            $this->migrateOrDeleteGroups();
        }
        $this->stopMemoryTracking();
    }

    /**
     * Add new groups to existing clients.
     */
    private function addGroupsToClients()
    {
        foreach ($this->fromMtGroupId as $mtGroupId) {
            // get group entity
            $mtGroupEntityId = MtGroup::query()->where('id', $mtGroupId)->value('affiliate_website_id');

            // get applications based on entity
            $applications = Application::query()
                ->whereHas('appRelation', function ($query) {
                    $query->where('parent_app_id', $this->agentAppId);
                })
                ->where('affiliate_website_id', $mtGroupEntityId)
                ->get();
            $this->logMemoryCheckpoint('after loading applications', $applications->count());

            // add the applications to the group
            foreach ($applications as $application) {
                AppAvailableGroup::query()->updateOrCreate([
                    'mt_group_id' => $mtGroupId,
                    'application_id' => $application->id,
                ]);
            }
        }
    }

    /**
     * Migrate or delete existing data based on the provided options.
     */
    private function migrateOrDeleteGroups()
    {
        $accounts = AppAvailableGroup::query()
            ->whereIn('mt_group_id', (array) $this->fromMtGroupId)
            ->when($this->agentAppId, function ($query) {
                $query->whereHas('application.appRelation', function ($query) {
                    $query->where('parent_app_id', $this->agentAppId);
                });
            })
            ->get();
        $this->logMemoryCheckpoint('after loading accounts', $accounts->count());

        if ($this->options === 'delete') {
            foreach ($accounts as $account) {
                $account->delete();
            }
        } elseif ($this->options === 'migrate') {
            foreach ($accounts as $account) {
                $account->mt_group_id = $this->toMtGroupId;
                $account->save();
            }
        }
    }
}
