<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('app_payment_banks', function (Blueprint $table) {
            $table->string('bank_name')->nullable()->default(null)->change();
            $table->string('beneficiary_name')->nullable()->default(null)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('app_payment_banks', function (Blueprint $table) {
            $table->string('bank_name')->change();
            $table->string('beneficiary_name')->change();
        });
    }
};
