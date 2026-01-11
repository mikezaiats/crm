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
        Schema::table('asic_answers', function (Blueprint $table) {
            $table->enum('is_selected', ['0', '1'])->after('is_text')->nullable();
            $table->integer('select_question_id')->after('is_selected')->nullable()->index();
            $table->integer('asic_answer')->after('select_question_id')->nullable()->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asic_answers', function (Blueprint $table) {
            $table->dropColumn('is_selected');
            $table->dropColumn('select_question_id');
            $table->dropColumn('asic_answer');
        });
    }
};
