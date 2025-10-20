<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use App\Mail\WalletTransferWithdraw;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendWalletTransferWithdrawEmailJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    protected $user;

    protected $withdrawTx;

    /**
     * Create a new job instance.
     */
    public function __construct($user, $withdrawTx)
    {
        $this->user = $user;
        $this->withdrawTx = $withdrawTx;

        $this->onQueue(config('queue.connections.database.queue_notify'));
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        Mail::to($this->user->email)
            ->locale(app()->getLocale())
            ->send(new WalletTransferWithdraw($this->withdrawTx));
    }
}
