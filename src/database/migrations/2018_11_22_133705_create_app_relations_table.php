<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppRelationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_relations', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('parent_app_id');
            $table->foreign('parent_app_id')->references('id')->on('applications')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('child_app_id');
            $table->foreign('child_app_id')->references('id')->on('applications')->onUpdate('cascade')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('app_relations');
    }
}
