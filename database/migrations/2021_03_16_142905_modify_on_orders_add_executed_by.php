<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyOnOrdersAddExecutedBy extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedInteger('executed_by')->after('extra_data')->nullable();
            $table->foreign('executed_by')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('order_logs', function (Blueprint $table) {
            $table->unsignedInteger('executed_by')->after('extra_data')->nullable();
            $table->foreign('executed_by')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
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
}
