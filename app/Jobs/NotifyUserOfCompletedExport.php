<?php

namespace App\Jobs;

use App\Mail\SendExportedExcelMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Traits\TracksJobMemory;

class NotifyUserOfCompletedExport implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(
        protected string $userEmail,
        protected string $fileName,
        protected string $filePath,
    ) {
        $this->onQueue(config('queue.queues_names.web.notify'));
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $this->startMemoryTracking();

        Mail::to($this->userEmail)->send(new SendExportedExcelMail($this->filePath, $this->fileName));

        $this->stopMemoryTracking();
    }
}
