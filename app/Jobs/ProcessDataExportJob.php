<?php

namespace App\Jobs;

use App\Http\Middleware\IngotbrokersMiddleware;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Spatie\Activitylog\Contracts\Activity;

class ProcessDataExportJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Create a new job instance.
     *
     * @param string $exportType The type of export to perform
     * @param array $filters Additional filters for the export
     * @param mixed $user The user requesting the export
     * @param string $fileName The name of the exported file
     * @param string|null $baseQuery The base SQL query (for FromQuery exports)
     * @param array|null $bindings Query bindings (for FromQuery exports)
     * @param mixed $collectionData Pre-aggregated data (for FromCollection exports)
     */
    public function __construct(
        protected string $exportType,
        protected array $filters,
        protected User $user,
        protected string $fileName = 'export',
        protected ?string $baseQuery = null,
        protected ?array $bindings = null,
        protected mixed $collectionData = null,
    ) {
        $this->onQueue(config('queue.queues_names.cron.long_run'));

        $this->fileName = $this->fileName.' #'.time();

        if ($this->user) {
            activity()
                ->causedBy($this->user)
                ->withProperties([
                    'export_type' => $this->exportType,
                    'fileName' => $this->fileName,
                    'email' => $this->user->getRawOriginal('email'),
                    'user_id' => $this->user->id,
                ])
                ->tap(function (Activity $activity) {
                    $activity->ip_address = ip_address();
                })
                ->useLog('Export')
                ->log("Exported $this->fileName");
        }
    }

    public function middleware(): array
    {
        return [new IngotbrokersMiddleware()];
    }

    /**
     * Execute the job.
     * This will be processed in the cronjobs application.
     */
    public function handle(): void
    {
    }
}
