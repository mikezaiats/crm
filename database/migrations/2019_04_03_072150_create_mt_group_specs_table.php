<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMtGroupSpecsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mt_group_specs', function (Blueprint $table) {
            $table->increments('id');
            $table->string('account_name');
            $table->float('min_deposit');
            $table->json('currencies');
            $table->string('spread_type');
            $table->json('trading_platform_ids');
            $table->json('product_cat_ids');
            $table->float('commissions')->default(0);
            $table->float('min_lot_size');
            $table->integer('leverage');
            $table->boolean('ea_allowed');
            $table->boolean('hedg_allowed');
            $table->boolean('neg_balance_protection');
            $table->boolean('swap_free')->nullable();
            $table->integer('stop_level');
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
        Schema::dropIfExists('mt_group_specs');
    }
}
