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
        Schema::create('app_relation_logs', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('app_relation_id');
            $table->foreign('app_relation_id')->references('id')->on('app_relations')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('parent_app_id')->nullable();
            $table->foreign('parent_app_id')->references('id')->on('applications')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('child_app_id')->nullable();
            $table->foreign('child_app_id')->references('id')->on('applications')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('closer_app_id')->nullable();
            $table->foreign('closer_app_id')->references('id')->on('applications')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('follower_app_id')->nullable();
            $table->foreign('follower_app_id')->references('id')->on('applications')->onUpdate('cascade')->onDelete('cascade');

            $table->string('comment')->nullable();

            $table->dateTime('follower_updated_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('app_relation_logs');
    }
};
