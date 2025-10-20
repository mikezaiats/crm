<?php

namespace Database\Seeders;

use App\Models\Transaction;
use Illuminate\Database\Seeder;

class FixUsdAmountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Fixing USD Amount for transactions...');

        // handle wallet transactions
        $no_usd_direction = Transaction::query()
            ->where('req_currency', 1)
            ->where('rec_currency', 1)
            ->where('status', Transaction::STATUS_APPROVED)
            ->whereNull('usd_amount')
            ->withAggregate('transactionType', 'name')
            ->get();

        if (!$no_usd_direction->isEmpty()) {
            $this->command->info('Fixing USD Amount for ' . $no_usd_direction->count() . ' transactions.');

            foreach ($no_usd_direction as $transaction) {
                $amount = $transaction->req_amount;

                $transaction->rec_amount = $amount;
                $transaction->usd_amount = $amount;
                $transaction->saveQuietly();

                $this->command->info('Fixing ' . $transaction->transaction_type_name . ' transaction ID: ' . $transaction->id);
            }
        }
    }
}
