<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use App\Models\Cellxpert\Transaction;
use App\Models\Cellxpert\Registration;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class CellxpertTransactionJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public $tries = 3;

    public $timeout = 120;

    public $backoff = [60, 120, 180];

    /**
     * Create a new job instance.
     */
    public function __construct(protected $transaction)
    {
        $this->onQueue(config('queue.queues_names.web.third_party'));
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (is_local_env()) {
            return;
        }

        $is_registered = Registration::query()->where('user_id', $this->transaction->application_id)->exists();

        $transaction_type = $this->transaction?->transactionType?->key;

        if ($is_registered && in_array($transaction_type, ['deposit', 'withdrawal'])) {
            Transaction::query()->create([
                'user_id' => $this->transaction->application_id,
                'transaction_id' => $this->transaction->id,
                'type' => $transaction_type,
                'amount' => $this->transaction->rec_amount,
                'date' => $this->transaction->executed_at ?? now(),
                'base_currency' => $this->transaction->recCurrency?->code,
                'product_id' => null,
            ]);
        }
    }
}
