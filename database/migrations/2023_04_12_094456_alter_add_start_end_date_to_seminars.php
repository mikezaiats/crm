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
        Schema::table('seminars', function (Blueprint $table) {
            $table->renameColumn('date', 'start_time');
            $table->dateTime('end_time')->after('language_id')->nullable();
            $table->string('location')->after('end_time');
            $table->unsignedInteger('timezone_id')->nullable()->after('language_id');
            $table->foreign('timezone_id')->references('id')->on('timezones')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('seminars', function (Blueprint $table) {
        });
    }
};
