<?php

use App\Models\AppPaymentBank;
use App\Models\PaymentGateway;
use App\Models\AppPaymentGateway;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $output = new Symfony\Component\Console\Output\ConsoleOutput();

        $slugs = ['cellulant', 'thunderx-instant'];
        $payment_gateways = PaymentGateway::query()->whereIn('slug', $slugs)->pluck('id')->toArray();
        $output->writeln('Moving '. implode(', ', (array) $slugs));

        $app_payment_gateways = AppPaymentGateway::query()->whereIn('payment_gateway_id', $payment_gateways)->get();
        $output->writeln('Moving '. count($app_payment_gateways) .' app payment gateways with there transations , transation logs and temporary funds');

        DB::beginTransaction();

        try {
            foreach ($app_payment_gateways as $app_payment_gateway) {
                $app_payment_bank = AppPaymentBank::query()->create([
                    'account_number' => $app_payment_gateway->account_number,
                    'application_id' => $app_payment_gateway->application_id,
                    'payment_gateway_id' => $app_payment_gateway->payment_gateway_id,
                ]);

                $app_payment_gateway->transactions()->update(['app_payment_id' => $app_payment_bank->id]);
                $app_payment_gateway->transactionLogs()->update(['app_payment_id' => $app_payment_bank->id]);
                $app_payment_gateway->temporaryFunds()->update(['app_payment_id' => $app_payment_bank->id]);
            }
            AppPaymentGateway::query()->whereIn('payment_gateway_id', $payment_gateways)->delete();

            DB::commit();
            $output->writeln('Finshed Moving App payment gateways to App payment banks');
        } catch (\Throwable$e) {
            DB::rollback();
            Log::error(['file' => 'migration 2022_11_01_080632_move_cellulant_thunderx_instant_to_app_payment_banks_table', 'message' => $e->getMessage()]);
            $output->writeln('something went wrong!');

            return false;
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
};
