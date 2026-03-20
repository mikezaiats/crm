<?php

namespace App\Jobs;

use App\Mail\RequestTransferFund;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Throwable;
use App\Traits\TracksJobMemory;

class SendInternalTransferRequestMailJob implements ShouldQueue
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
    public function __construct(public $transaction)
    {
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

        $transaction = $this->transaction;

        // Gather recipient emails based on role and account manager presence
        $recipients = array_filter([
            $transaction->role?->department_email,
            $transaction->accountManager?->mainUser?->email,
        ]);

        if (!empty($recipients)) {
            try {
                // Extract transfer details for the email notification
                $transferDetails = [
                    'transfer_from' => $transaction->senderMtAccount?->login,
                    'transfer_to' => $transaction->recMtAccount?->login,
                    'transfer_amount' => $transaction->req_amount . ' ' . $transaction->reqCurrency->code,
                    'user_name' => $transaction->executedBy?->full_name,
                ];

                // Send transfer fund request email
                Mail::to($recipients)->send(new RequestTransferFund($transferDetails));
            } catch (Throwable $e) {
            }
        }

        $this->stopMemoryTracking();
    }
}
