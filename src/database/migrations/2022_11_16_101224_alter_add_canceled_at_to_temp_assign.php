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
        Schema::whenTableDoesntHaveColumn('temporary_assigned_leads', 'canceled_at', function (Blueprint $table) {
            $table->dateTime('canceled_at')->after('to_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('temporary_assigned_leads', function (Blueprint $table) {
            $table->dropColumn(['canceled_at']);
        });
    }
};
