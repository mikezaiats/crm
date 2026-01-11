<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // drop asic_answer_advanced_logics
        Schema::dropIfExists('asic_answer_advanced_logics');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
