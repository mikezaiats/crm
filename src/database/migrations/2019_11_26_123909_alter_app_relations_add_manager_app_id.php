<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterAppRelationsAddManagerAppId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('app_relations', function (Blueprint $table) {
            $table->unsignedInteger('closer_app_id')->after('child_app_id')->nullable();
            $table->foreign('closer_app_id')->references('id')->on('applications')->onUpdate('cascade')->onDelete('cascade');
            $table->unsignedInteger('follower_app_id')->after('closer_app_id')->nullable();
            $table->foreign('follower_app_id')->references('id')->on('applications')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('app_relations', function (Blueprint $table) {
            $table->dropForeign('app_relations_closer_app_id_foreign');
            $table->dropColumn('closer_app_id');
            $table->dropForeign('app_relations_follower_app_id_foreign');
            $table->dropColumn('follower_app_id');
        });
    }
}
