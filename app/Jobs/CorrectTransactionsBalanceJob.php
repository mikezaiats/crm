<?php

namespace App\Jobs;

use App\Models\Application;
use App\Models\AppWallet;
use App\Models\DailyAppWallet;
use App\Models\Transaction;
use App\Models\TransactionType;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use App\Traits\TracksJobMemory;

class CorrectTransactionsBalanceJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;
    use TracksJobMemory;

    public function __construct(private $app_id)
    {
        $this->onQueue((string) config('queue.queues_names.web.transaction'));
    }

    public function handle(): void
    {
        $this->startMemoryTracking();

        $application = Application::query()->find($this->app_id);

        $this->correctTransactionsBalance();

        $this->logMemoryCheckpoint('after correctTransactionsBalance');

        if ($application->mainAppWallet) {
            $this->fillAppWalletDailies();
            $this->logMemoryCheckpoint('after fillAppWalletDailies');
        }

        $this->stopMemoryTracking();
    }

    private function correctTransactionsBalance(): void
    {
        $withdrawals_ids = TransactionType::query()->whereIn('direction', ['out'])->pluck('id')->toArray();
        $deposit_ids = TransactionType::query()->whereNotIn('direction', ['in'])->pluck('id')->toArray();
        $currentBalance = 0;

        $chunkSize = 100;

        Transaction::query()
            ->with('transactionType')
            ->where('application_id', $this->app_id)
            ->orderBy('id')
            ->chunk($chunkSize, function ($transactions) use (&$currentBalance, $withdrawals_ids, $deposit_ids) {
                $updates = [];

                foreach ($transactions as $transaction) {
                    // Adjust balance based on transaction type
                    if ($transaction->status == '1') {
                        if (in_array($transaction->transaction_type_id, $withdrawals_ids)) {
                            $currentBalance -= $transaction->req_amount;
                        } elseif (in_array($transaction->transaction_type_id, $deposit_ids)) {
                            $currentBalance += $transaction->rec_amount;
                        }
                    } elseif ($transaction->status == '0' && in_array($transaction->transaction_type_id, $withdrawals_ids)) {
                        $currentBalance -= $transaction->req_amount;
                    }

                    $updates[] = [
                        'id' => $transaction->id,
                        'wallet_balance_after_transaction' => $currentBalance,
                    ];
                }

                // Database Transaction to ensure consistency
                DB::transaction(function () use ($updates) {
                    // Bulk update for transactions
                    foreach ($updates as $update) {
                        Transaction::query()->where('id', $update['id'])
                            ->update(['wallet_balance_after_transaction' => $update['wallet_balance_after_transaction']]);
                    }
                });
            });
    }

    private function fillAppWalletDailies(): void
    {
        $wallet = AppWallet::query()->withAggregate('application', 'created_at')->where('application_id', $this->app_id)->first();
        if ($wallet) {
            $end_period = Carbon::now()->subDay()->toDateString();
            $start_period = Carbon::parse($wallet->created_at)->toDateString();

            $transactions = Transaction::query()
                ->where('application_id', $this->app_id)
                ->where('status', Transaction::STATUS_APPROVED)
                ->orderBy('id')
                ->get();

            $this->logMemoryCheckpoint('after loading all transactions', $transactions->count());

            # loop through the days between the application created date and yesterday
            $loop = Carbon::parse($start_period);
            $end_of_loop = Carbon::parse($end_period);
            $loop_days = $loop->diffInDays($end_of_loop);

            $last_wallet_previous_balance = 0;

            for ($i = 0; $i <= $loop_days; $i++) {
                # get the last transaction for the current day
                $date = $loop->toDateString(); // Assuming this gives 'Y-m-d'

                // Get transactions for the day
                $filteredTransactions = $transactions->filter(function ($transaction) use ($date) {
                    return $transaction->created_at->toDateString() == $date;
                });

                // Get the last transaction of that day
                $last_transaction = $filteredTransactions->last();

                if ($last_transaction) {
                    $last_wallet_previous_balance = $last_transaction->wallet_balance_after_transaction;
                }

                # if the wallet daily for the current day not exist
                DailyAppWallet::query()
                    ->updateOrCreate([
                        'app_wallet_id' => $wallet->id,
                        'currency_id' => $wallet->currency_id,
                        'created_at' => $loop->toDateString(),
                    ], [
                        'balance' => $last_wallet_previous_balance,
                    ]);

                # add day to $start_of_loop
                $loop = $loop->addDay();
            }
        }
    }
}
