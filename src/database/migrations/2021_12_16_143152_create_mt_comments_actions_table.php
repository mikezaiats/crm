<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMTCommentsActionsTable extends Migration
{
    public function up()
    {
        Schema::create('mt_actions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->unsignedInteger('model_id');
            $table->string('model_type');
            $table->unsignedInteger('email_tag_id')->nullable();
            $table->foreign('email_tag_id')->references('id')->on('email_tags');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('mt_actions');
    }
}
