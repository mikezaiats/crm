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
        Schema::table('user_login_logs', function (Blueprint $table) {
            $table->string('device_type')->nullable()->after('platform');
            $table->string('device_family')->nullable()->after('device_type');
            $table->string('latitude')->nullable()->after('device_family');
            $table->string('longitude')->nullable()->after('latitude');
            $table->string('isp')->nullable()->after('longitude');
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
