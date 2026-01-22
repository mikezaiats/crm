<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->increments('id');
            $table->string('sector')->nullable();
            $table->string('aum')->nullable();
            $table->string('contract_size');
            $table->string('commission')->nullable();
            $table->string('margin')->nullable();
            $table->string('margin_call')->nullable();
            $table->string('spread')->nullable();
            $table->string('order_level')->nullable();
            $table->string('minimum_fluctuation')->nullable();
            $table->string('trading_months')->nullable();
            $table->string('trading_days')->nullable();
            $table->string('trading_hours')->nullable();
            $table->string('execution')->nullable();
            $table->enum('future_or_spot', ['future', 'spot'])->default('spot');
            $table->string('country_id')->index()->nullable();
            $table->string('tick_price')->nullable();
            $table->string('listed_companies')->nullable();
            $table->json('websites')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('contracts');
    }
}
