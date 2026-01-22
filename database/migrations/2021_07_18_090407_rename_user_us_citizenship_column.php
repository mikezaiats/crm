<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameUserUsCitizenshipColumn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_us_citizenship_answers', function (Blueprint $table) {
            $table->renameColumn('user_us_citizenship_question_id', 'us_citizenship_question_id');
            $table->foreign('us_citizenship_question_id', 'us_citizenship_questions_id_fk_1')->references('id')->on('us_citizenship_questions')->onUpdate('cascade')->onDelete('cascade');
            $table->renameColumn('user_us_citizenship_answer_id', 'us_citizenship_answer_id');
            $table->foreign('us_citizenship_answer_id', 'us_citizenship_answers_id_fk_1')->references('id')->on('us_citizenship_answers')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
