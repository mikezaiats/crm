<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTemporaryFundsAddRecCurrencyId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('temporary_funds', function (Blueprint $table) {
            $table->unsignedInteger('req_currency');
            $table->foreign('req_currency')->references('id')->on('currencies');

            $table->unsignedInteger('rec_currency')->nullable();
            $table->foreign('rec_currency')->references('id')->on('currencies');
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
}
