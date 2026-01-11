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
        Schema::table('disabled_applications', function (Blueprint $table) {
            $table->string('token')->after('comment')->nullable();
            $table->timestamp('token_expires_at')->after('comment')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('disabled_applications', function (Blueprint $table) {
            $table->dropColumn('token');
            $table->dropColumn('token_expires_at');
        });
    }
};
