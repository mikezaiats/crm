<?php

use App\Models\PaymentGateway;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddCountriesWithdrawToPaymentGatewaysTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // adding countries_withdraw column with
        //and update the new fields with countries value
        Schema::table('payment_gateways', function (Blueprint $table) {
            $table->json('countries_withdraw')->after('countries')->nullable();
        });

        PaymentGateway::query()->withTrashed()
            ->whereNull('countries_withdraw')
            ->update([
                'countries_withdraw' => DB::raw('`countries`'),
            ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('payment_gateways', function (Blueprint $table) {
        });
    }
}
