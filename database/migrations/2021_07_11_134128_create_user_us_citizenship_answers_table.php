<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserUsCitizenshipAnswersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_us_citizenship_answers', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $table->unsignedInteger('user_us_citizenship_question_id');
            $table->foreign('user_us_citizenship_question_id', 'user_us_citizenship_questions_id_fk')->references('id')->on('us_citizenship_questions')->onUpdate('cascade')->onDelete('cascade');
            $table->unsignedInteger('user_us_citizenship_answer_id')->nullable();
            $table->foreign('user_us_citizenship_answer_id', 'user_us_citizenship_answers_id_fk')->references('id')->on('us_citizenship_answers')->onUpdate('cascade')->onDelete('cascade');
            $table->string('answer_text');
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
        Schema::dropIfExists('user_us_citizenship_answers');
    }
}
