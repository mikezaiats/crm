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
        Schema::connection('auditing')->table('activity_log', function (Blueprint $table) {
            $table->ipAddress()->nullable()->after('causer_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('auditing')->table('activity_log', function (Blueprint $table) {
            $table->dropColumn('ip_address');
        });
    }
};
