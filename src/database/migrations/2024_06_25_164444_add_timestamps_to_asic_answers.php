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
        Schema::table('asic_questions', function (Blueprint $table) {
            $table->timestamp('updated_at')->after('is_numeric')->nullable();
            $table->timestamp('created_at')->after('is_numeric')->nullable();
        });

        Schema::table('asic_answers', function (Blueprint $table) {
            $table->timestamp('updated_at')->after('is_text')->nullable();
            $table->timestamp('created_at')->after('is_text')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
