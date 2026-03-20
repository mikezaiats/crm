<?php

namespace App\Jobs;

use Exception;
use ReflectionException;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Traits\TracksJobMemory;

class MailingJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    protected $user;

    protected $lang;

    public $tries = 3;

    public $backoff = [60, 120, 180];

    public $timeout = 60;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(protected $to, protected $mailer, protected $cc = null, protected $bcc = null, protected $locale = null)
    {
        $this->user = auth()->user();

        $this->lang = $this->user?->language->abbreviation ?? $locale ?? 'en';

        $this->onQueue(config('queue.queues_names.web.notify'));
    }

    /**
     * Execute the job.
     *
     * @return void
     *
     * @throws ReflectionException
     * @throws Exception
     */
    public function handle()
    {
        $this->startMemoryTracking();

        $recipients = array_filter(array_unique((array) $this->to));

        Mail::to($recipients)
            ->locale($this->lang)
            ->cc($this->cc)
            ->bcc($this->bcc)
            ->send($this->mailer);

        $this->stopMemoryTracking();
    }
}
