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
        Schema::table('mt5_deals', function (Blueprint $table) {
            $table->dateTime('Time')->default('1970-01-01 00:00:00')->change();
            $table->dateTime('TimeMsc')->default('1970-01-01 00:00:00.000000')->change();

            $mt5_deals = Schema::getConnection()->getDoctrineSchemaManager();

            $doctrineTable = $mt5_deals->introspectTable('mt5_deals');

            if (!$doctrineTable->hasIndex('mt5_deals_symbol_index')) {
                $table->index('Time', 'mt5_deals_symbol_index');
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
