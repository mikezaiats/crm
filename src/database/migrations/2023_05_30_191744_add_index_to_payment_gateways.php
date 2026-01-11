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
        Schema::table('payment_gateways', function (Blueprint $table) {
            $payment_gateways = Schema::getConnection()->getDoctrineSchemaManager();

            $doctrineTable = $payment_gateways->introspectTable('payment_gateways');

            if (!$doctrineTable->hasIndex('payment_gateways_slug_index')) {
                $table->index('slug', 'payment_gateways_slug_index');
            }

            if (!$doctrineTable->hasIndex('mt5_deals_allow_withdraw_index')) {
                $table->index('allow_withdraw', 'mt5_deals_allow_withdraw_index');
            }

            if (!$doctrineTable->hasIndex('mt5_deals_financeable_index')) {
                $table->index('financeable', 'mt5_deals_financeable_index');
            }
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
};
