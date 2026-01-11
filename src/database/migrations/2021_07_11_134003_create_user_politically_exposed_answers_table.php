<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserPoliticallyExposedAnswersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_politically_exposed_answers', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $table->unsignedInteger('politically_exposed_question_id');
            $table->foreign('politically_exposed_question_id', 'politically_exposed_question_id_fk')->references('id')->on('politically_exposed_questions')->onUpdate('cascade')->onDelete('cascade');
            $table->unsignedInteger('politically_exposed_answer_id')->nullable();
            $table->foreign('politically_exposed_answer_id', 'politically_exposed_answers_id_fk')->references('id')->on('politically_exposed_answers')->onUpdate('cascade')->onDelete('cascade');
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
        Schema::dropIfExists('user_politically_exposed_answers');
    }
}
