<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppPointsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_points', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id');
            $table->foreign('application_id')->references('id')->on('applications')->onUpdate('cascade')->onDelete('cascade');
            $table->integer('points')->default(0);
            $table->integer('current_points')->default(0);
            $table->unsignedInteger('membership_type_id');
            $table->foreign('membership_type_id')->references('id')->on('membership_types')->onUpdate('cascade')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn('points');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('app_points');
    }
}
