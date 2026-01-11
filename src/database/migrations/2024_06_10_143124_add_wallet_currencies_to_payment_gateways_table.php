<?php

use App\Models\Currency;
use App\Models\PaymentGateway;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('payment_gateways', function (Blueprint $table) {
            $table->json('wallet_currencies')->nullable()->after('currencies');
        });

        $wallet_currencies = Currency::query()->where('is_walletable', '1')->pluck('id')->toArray();
        $wallet_currencies = array_map('strval', $wallet_currencies);

        $payment_gateways = PaymentGateway::all();
        foreach ($payment_gateways as $payment_gateway) {
            $payment_gateway->wallet_currencies = $wallet_currencies;
            $payment_gateway->save();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_gateways', function (Blueprint $table) {
        });
    }
};
