<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommentLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('comment_logs', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('comment_id');
            $table->foreign('comment_id')->references('id')->on('comments')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedInteger('model_id');
            $table->string('model_type');
            $table->unsignedInteger('admin_user_id');
            $table->foreign('admin_user_id')->references('id')->on('users')->cascadeOnUpdate()->cascadeOnDelete();
            $table->text('comment');
            $table->string('attachment')->nullable();
            $table->string('action_type')->nullable()->default('comment');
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
        Schema::dropIfExists('comment_logs');
    }
}
