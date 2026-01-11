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
        Schema::table('sales_targets', function (Blueprint $table) {
            $table->integer('total_deposits')->after('total_calls')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::whenTableHasColumn('sales_targets', 'total_deposits', function (Blueprint $table) {
            $table->dropColumn('total_deposits');
        });
    }
};
