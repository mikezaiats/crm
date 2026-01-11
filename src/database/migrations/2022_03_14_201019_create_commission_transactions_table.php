<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommissionTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('commission_transactions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('ticket_id');
            $table->unsignedInteger('mt_account_id');
            $table->unsignedInteger('symbol_id');
            $table->unsignedInteger('security_id');
            $table->unsignedInteger('agent_app_id');
            $table->unsignedInteger('trading_platform_id');
            $table->double('commission');
            $table->double('trade_volume');
            $table->dateTime('trade_time');
            $table->unsignedInteger('ib_offer_config_details_id');
            $table->unsignedInteger('app_available_offer_id');
            $table->string('commission_receiver');
            $table->smallInteger('order_type');
            $table->string('trade_type');
            $table->double('price');
            $table->double('contract_size');
            $table->smallInteger('paid')->default(0);
            $table->dateTime('paid_at')->nullable();
            $table->string('offer_currency');
            $table->foreign('mt_account_id')->references('id')->on('mt_accounts')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('symbol_id')->references('id')->on('symbols')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('security_id')->references('id')->on('securities')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('ib_offer_config_details_id')->references('id')->on('ib_offer_config_details')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('trading_platform_id')->references('id')->on('trading_platforms')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('agent_app_id')->references('id')->on('applications')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('app_available_offer_id')->references('id')->on('app_available_offers')->cascadeOnUpdate()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('commission_transactions');
    }
}
