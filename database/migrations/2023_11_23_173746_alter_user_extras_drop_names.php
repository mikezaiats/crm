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
        Schema::table('user_extras', function (Blueprint $table) {
            $table->dropColumn(['english_name', 'arabic_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
