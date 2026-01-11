<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('question_dependencies', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('question_id');
            $table->foreign('question_id')->references('id')->on('asic_questions')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('answer_id');
            $table->foreign('answer_id')->references('id')->on('asic_answers')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('dependent_question_id');
            $table->foreign('dependent_question_id')->references('id')->on('asic_questions')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('dependent_answer_id');
            $table->foreign('dependent_answer_id')->references('id')->on('asic_answers')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('dependent_question_id_second')->nullable();
            $table->foreign('dependent_question_id_second')->references('id')->on('asic_questions')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('dependent_answer_id_second')->nullable();
            $table->foreign('dependent_answer_id_second')->references('id')->on('asic_answers')->onUpdate('cascade')->onDelete('cascade');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('question_dependencies');
    }
};
