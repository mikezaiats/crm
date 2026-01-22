<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWebinarsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('webinars', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title');
            $table->string('avatar');
            $table->text('description');
            $table->string('influencer_name');
            $table->text('speaker_brief');
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->string('duration');
            $table->unsignedInteger('language_id');
            $table->foreign('language_id')->references('id')->on('languages')->onDelete('cascade')->onUpdate('cascade');
            $table->text('agenda');
            $table->string('url');
            $table->string('limit')->nullable();
            $table->string('actual_attendees')->nullable();
            $table->enum('status', ['-1', '0', '1'])->default('0');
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
        Schema::dropIfExists('webinars');
    }
}
