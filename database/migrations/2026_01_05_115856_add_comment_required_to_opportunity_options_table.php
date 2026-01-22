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
        Schema::whenTableDoesntHaveColumn('opportunity_options', 'comment_required', function (Blueprint $table) {
            $table->boolean('comment_required')->after('active')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::whenTableHasColumn('opportunity_options', 'comment_required', function (Blueprint $table) {
            $table->dropColumn('comment_required');
        });
    }
};
