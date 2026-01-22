<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterCallHistory extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('calls_history', function (Blueprint $table) {
            $table->dateTime('updated_at')->default('CURRENT_TIMESTAMP')->nullable(false)->change();

            $table->dateTime('created_at')->default('CURRENT_TIMESTAMP')->nullable(false)->change();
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
