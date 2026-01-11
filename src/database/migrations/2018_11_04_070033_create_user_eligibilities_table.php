<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserEligibilitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_eligibilities', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('application_id');
            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade')->onUpdate('cascade');

            $table->unsignedInteger('asic_question_id');
            $table->foreign('asic_question_id')->references('id')->on('asic_questions');

            $table->unsignedInteger('asic_answer_id')->nullable();
            $table->foreign('asic_answer_id')->references('id')->on('asic_answers');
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
        Schema::dropIfExists('user_eligibilities');
    }
}
