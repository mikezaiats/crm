<?php

use App\Models\AppPaymentBank;
use App\Models\Country;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterAppPaymentBanksAddRoutingColumn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('app_payment_banks', function (Blueprint $table) {
            $table->string('routing')->nullable()->after('iban');
        });

        AppPaymentBank::query()->withTrashed()
        ->where('country_id', Country::query()->where('country_code', 'US')->value('id'))
        ->update([
            'routing' => DB::raw('iban'),
            'iban' => null,
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
