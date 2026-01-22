<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up()
    {
        Schema::table('payment_gateway_exceptions', function (Blueprint $table) {
            $table->unsignedInteger('alternative_payment_id')->nullable()->after('payment_gateway_id');
            $table->foreign('alternative_payment_id')->references('id')->on('payment_gateways');
        });
    }

    public function down()
    {
        Schema::table('payment_gateway_exceptions', function (Blueprint $table) {
            $table->dropColumn('alternative_payment_id');
        });
    }
};
