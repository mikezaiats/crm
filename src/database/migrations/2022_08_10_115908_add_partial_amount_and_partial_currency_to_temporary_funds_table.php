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
        Schema::table('temporary_funds', function (Blueprint $table) {
            $table->string('partial_amount')->after('fund_token')->nullable();
            $table->string('partial_currency')->after('fund_token')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('temporary_funds', function (Blueprint $table) {
        });
    }
};
