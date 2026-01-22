<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterPaymentExceptionsAddNewFields extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('payment_gateway_exceptions', function (Blueprint $table) {
            $table->integer('min_deposit')->nullable()->after('withdrawal_fees');
            $table->integer('max_deposit')->nullable()->after('min_deposit');
            $table->integer('min_withdrawal')->nullable()->after('max_deposit');
            $table->integer('max_withdrawal')->nullable()->after('min_withdrawal');
        });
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
