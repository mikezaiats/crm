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
        Schema::whenTableDoesntHaveColumn('transactions', 'extra_details', function (Blueprint $table) {
            $table->json('extra_details')->nullable()->after('executed_by');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::whenTableHasColumn('transactions', 'extra_details', function (Blueprint $table) {
            $table->dropColumn('extra_details');
        });
    }
};
