<?php

namespace App\Jobs;

use App\Http\Middleware\Ingotbrokers;
use App\Mail\NotifyJobFailed;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Spatie\Activitylog\Contracts\Activity;
use Throwable;

class ExportDataToExcelJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(
        protected string $class,
        protected $controller,
        protected string $method,
        protected array  $request,
        protected string $fileName = 'export',
        protected string $email = '',
        protected $user_id = null,
        protected $action_parameters = [],
    ) {
        $this->onQueue(config('queue.connections.database.queue_long_run'));

        $user = auth()->user();

        if (!$this->email) {
            $this->email = $user->getRawOriginal('email');
        }

        if (!$this->user_id) {
            $this->user_id = $user->id;
        }

        $this->fileName = $this->fileName . ' #' . time();

        activity()
            ->causedBy($user)
            ->withProperties([
                'class' => $this->class,
                'controller' => $this->controller,
                'request' => $this->request,
                'fileName' => $this->fileName,
                'method' => $this->method,
                'email' => $this->email,
                'user_id' => $this->user_id,
                'action_parameters' => $this->action_parameters,
            ])
            ->tap(function (Activity $activity) {
                $activity->ip_address = ip_address();
            })
            ->useLog('Export')
            ->log("Exported $this->fileName");
    }

    public function middleware()
    {
        return [new Ingotbrokers()];
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        if ($this->user_id) {
            auth()->loginUsingId($this->user_id);
        }

        File::ensureDirectoryExists(public_path('csv'), 775);

        if (!File::exists($path = public_path("csv/$this->fileName.xlsx"))) {
            File::put($path, null);
        }

        (new $this->class(
            $this->user_id,
            $this->request,
            $this->action_parameters,
        ))->queue($path)
            ->allOnQueue(config('queue.connections.database.queue_long_run'))
            ->chain([
                new NotifyUserOfCompletedExport(
                    userEmail: $this->email,
                    fileName: $this->fileName,
                    filePath: $path,
                ),
            ]);
    }

    public function failed(Throwable $exception): void
    {
        dispatch(
            new MailingJob(
                $this->email,
                new NotifyJobFailed(
                    exception: $exception,
                    jobName: 'Export Data to Excel',
                )
            )
        );
    }
}
