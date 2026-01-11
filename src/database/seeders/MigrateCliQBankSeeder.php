<?php

namespace Database\Seeders;

use App\Models\AppPaymentBank;
use App\Models\AppPaymentGateway;
use App\Models\PaymentGateway;
use App\Models\Transaction;
use App\Models\TransactionLog;
use Illuminate\Database\Seeder;

class MigrateCliQBankSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cliq_gateway_id = PaymentGateway::query()->where('slug', 'cliq')->value('id');

        $app_banks = AppPaymentBank::query()
        ->where('payment_gateway_id', $cliq_gateway_id)
        ->with([
            'transactions',
            'transactionLogs',
        ])
        ->get();

        $this->command->info('Found ' . $app_banks->count() . ' CliQ banks to migrate.');

        foreach ($app_banks as $bank) {
            $account_number = $bank->account_number;
            $wallet_type = is_numeric($account_number) ? 'mobile' : 'alias';
            $new_gateway = AppPaymentGateway::query()->updateOrCreate([
                'application_id' => $bank->application_id,
                'payment_gateway_id' => $cliq_gateway_id,
                'account_number' => $account_number,
                'extra_data' => [
                    'wallet_type' => $wallet_type,
                ],
            ], [
                'created_at' => $bank->created_at,
                'updated_at' => $bank->updated_at,
            ]);

            $new_gateway_id = $new_gateway->id;

            // migrate transactions
            $this->command->info("Countering transactions for bank ID {$bank->id}: " . $bank->transactions->count());
            foreach ($bank->transactions as $transaction) {
                Transaction::where('id', $transaction->id)
                    ->update(['app_payment_id' => $new_gateway_id]);
            }

            // migrate transaction logs
            foreach ($bank->transactionLogs as $log) {
                TransactionLog::where('id', $log->id)
                    ->update(['app_payment_id' => $new_gateway_id]);
            }

            $bank->delete();
        }
    }
}
