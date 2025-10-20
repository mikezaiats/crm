<?php

namespace Database\Seeders;

use App\Models\AppPaymentBank;
use App\Models\AppPaymentGateway;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RemoveDuplicateFinancialInformation extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Removing duplicate AppPaymentBanks...');

        $appPaymentBanks = AppPaymentBank::select(
            DB::raw('MAX(id) as id'),
            DB::raw('COUNT(id) as count'),
            'account_number',
            'application_id',
            'payment_gateway_id',
            DB::raw('MAX(created_at) as created_at')
        )
            ->groupBy('application_id', 'payment_gateway_id', 'account_number')
            ->having('count', '>', 1)
            ->orderBy('created_at', 'desc')
            ->get();

        foreach ($appPaymentBanks as $appPaymentBank) {
            $this->command->info('Removing duplicate financial information for application ' . $appPaymentBank->application_id . ' and payment gateway ' . $appPaymentBank->payment_gateway_id . ' and account number ' . $appPaymentBank->account_number);
            AppPaymentBank::query()->where('application_id', $appPaymentBank->application_id)
                ->where('payment_gateway_id', $appPaymentBank->payment_gateway_id)
                ->where('account_number', $appPaymentBank->account_number)
                ->where('id', '!=', $appPaymentBank->id)
                ->delete();
        }

        $this->command->info('Done!');

        $this->command->info('Removing duplicate AppPaymentGateways...');
        $appPaymentGateways = AppPaymentGateway::select(
            DB::raw('MAX(id) as id'),
            DB::raw('COUNT(id) as count'),
            'application_id',
            'payment_gateway_id',
            'account_number',
            DB::raw('MAX(created_at) as created_at')
        )
            ->groupBy('application_id', 'payment_gateway_id', 'account_number')
            ->having('count', '>', 1)
            ->orderBy('created_at', 'desc')
            ->get();

        foreach ($appPaymentGateways as $appPaymentGateway) {
            $this->command->info('Removing duplicate financial information for application ' . $appPaymentGateway->application_id . ' and payment gateway ' . $appPaymentGateway->payment_gateway_id);
            AppPaymentGateway::query()->where('application_id', $appPaymentGateway->application_id)
                ->where('payment_gateway_id', $appPaymentGateway->payment_gateway_id)
                ->where('id', '!=', $appPaymentGateway->id)
                ->delete();
        }
    }
}
