<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use App\Mail\MtAccountDeposit;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Traits\TracksJobMemory;

class SendMtAccountDepositEmailJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    protected $user;

    protected $netAmount;

    protected $accountCurrencyCode;

    protected $accountLogin;

    /**
     * Create a new job instance.
     */
    public function __construct($user, $netAmount, $accountCurrencyCode, $accountLogin)
    {
        $this->user = $user;
        $this->netAmount = $netAmount;
        $this->accountCurrencyCode = $accountCurrencyCode;
        $this->accountLogin = $accountLogin;

        $this->onQueue(config('queue.queues_names.web.notify'));
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        $this->startMemoryTracking();

        Mail::to($this->user->email)
            ->locale(app()->getLocale())
            ->send(new MtAccountDeposit(
                $this->netAmount,
                $this->accountCurrencyCode,
                $this->accountLogin,
                $this->user
            ));

        $this->stopMemoryTracking();
    }
}
