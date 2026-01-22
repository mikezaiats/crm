<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserPoliticallyPersonAnswersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_politically_person_answers', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('politically_person_question_id');
            $table->foreign('politically_person_question_id', 'politically_question')->references('id')->on('politically_person_questions')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('politically_person_answer_id')->nullable();
            $table->foreign('politically_person_answer_id', 'politically_answer')->references('id')->on('politically_person_answers')->onUpdate('cascade')->onDelete('cascade');

            $table->string('answer_text')->nullable();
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
        Schema::dropIfExists('user_politically_person_answers');
    }
}
