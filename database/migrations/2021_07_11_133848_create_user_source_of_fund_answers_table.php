<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserSourceOfFundAnswersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_source_of_fund_answers', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $table->unsignedInteger('source_of_fund_question_id');
            $table->foreign('source_of_fund_question_id')->references('id')->on('source_of_fund_questions')->onUpdate('cascade')->onDelete('cascade');
            $table->unsignedInteger('source_of_fund_answer_id')->nullable();
            $table->foreign('source_of_fund_answer_id')->references('id')->on('source_of_fund_answers')->onUpdate('cascade')->onDelete('cascade');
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
        Schema::dropIfExists('user_source_of_fund_answers');
    }
}
