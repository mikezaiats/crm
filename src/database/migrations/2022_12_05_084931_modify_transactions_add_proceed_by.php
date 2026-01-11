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
        Schema::table('transactions', function (Blueprint $table) {
            $table->unsignedInteger('proceed_by')->after('executed_by')->nullable()->default(null);
            $table->foreign('proceed_by')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
        });

        Schema::table('transaction_logs', function (Blueprint $table) {
            $table->unsignedInteger('proceed_by')->after('executed_by')->nullable();
            $table->foreign('proceed_by')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign('proceed_by');
            $table->dropColumn('proceed_by');
        });

        Schema::table('transaction_logs', function (Blueprint $table) {
            $table->dropForeign('proceed_by');
            $table->dropColumn('proceed_by');
        });
    }
};
