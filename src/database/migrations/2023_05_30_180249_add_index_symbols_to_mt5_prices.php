<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    protected $connection = 'mysql_mt5';

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('mt5_prices', function (Blueprint $table) {
            $table->dateTime('Time')->default('1970-01-01 00:00:00')->change();

            $mt5_prices = Schema::getConnection()->getDoctrineSchemaManager();

            $doctrineTable = $mt5_prices->introspectTable('mt5_prices');

            if (!$doctrineTable->hasIndex('mt5_prices_symbol_index')) {
                $table->index('Symbol', 'mt5_prices_symbol_index');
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
