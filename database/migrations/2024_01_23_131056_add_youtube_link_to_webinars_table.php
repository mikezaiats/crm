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
        Schema::whenTableDoesntHaveColumn('webinars', 'youtube_link', function (Blueprint $table) {
            $table->string('youtube_link')->after('url')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::whenTableHasColumn('webinars', 'youtube_link', function (Blueprint $table) {
            $table->dropColumn('youtube_link');
        });
    }
};
