<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use App\Mail\MtAccountWithdraw;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Traits\TracksJobMemory;

class SendMtAccountWithdrawEmailJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    protected $user;

    protected $netDepositAmount;

    protected $fromCurrencyCode;

    protected $fromLogin;

    protected $transferTo;

    /**
     * Create a new job instance.
     */
    public function __construct($user, $netDepositAmount, $fromCurrencyCode, $fromLogin, $transferTo)
    {
        $this->user = $user;
        $this->netDepositAmount = $netDepositAmount;
        $this->fromCurrencyCode = $fromCurrencyCode;
        $this->fromLogin = $fromLogin;
        $this->transferTo = $transferTo;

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
            ->send(new MtAccountWithdraw(
                amount: $this->netDepositAmount,
                currency: $this->fromCurrencyCode,
                login: $this->fromLogin,
                user: $this->user,
                transfer_to: $this->transferTo
            ));

        $this->stopMemoryTracking();
    }
}
