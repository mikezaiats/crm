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
        Schema::table('source_of_fund_answers', function (Blueprint $table) {
            $table->boolean('is_text')->default(false)->after('source_of_fund_question_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('source_of_fund_answers', function (Blueprint $table) {
        });
    }
};
