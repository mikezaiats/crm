<?php

namespace App\Jobs;

use App\Mail\NotifyMarketReportMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Traits\TracksJobMemory;

class SendMarketReportEmailJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    public function __construct(protected $id, protected $lang, protected $user_email, protected $source, protected $user_name)
    {
        $this->onQueue(config('queue.queues_names.web.notify'));
    }

    public function handle(): void
    {
        $this->startMemoryTracking();

        Mail::to($this->user_email)
            ->locale($this->lang)
            ->send(new NotifyMarketReportMail($this->id, $this->lang, $this->source, $this->user_email, $this->user_name));

        $this->stopMemoryTracking();
    }
}
