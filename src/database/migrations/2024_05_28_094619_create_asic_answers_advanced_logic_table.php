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
        Schema::create('asic_answer_advanced_logics', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('answer_id');
            $table->foreign('answer_id')->references('id')->on('asic_answers')->onDelete('cascade')->onUpdate('cascade');

            $table->unsignedInteger('question_id');
            $table->foreign('question_id')->references('id')->on('asic_questions')->onDelete('cascade')->onUpdate('cascade');

            $table->unsignedInteger('dependency_answer_id');
            $table->foreign('dependency_answer_id')->references('id')->on('asic_answers')->onDelete('cascade')->onUpdate('cascade');

            $table->boolean('correct');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asic_answer_advanced_logics');
    }
};
