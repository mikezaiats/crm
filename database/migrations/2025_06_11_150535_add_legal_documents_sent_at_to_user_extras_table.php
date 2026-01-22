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
        Schema::whenTableDoesntHaveColumn('user_extras', 'legal_docs_signed_at', function (Blueprint $table) {
            $table->timestamp('legal_docs_signed_at')
                ->nullable()
                ->after('documents_verification');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::whenTableHasColumn('user_extras', 'legal_docs_signed_at', function (Blueprint $table) {
            $table->dropColumn('legal_docs_signed_at');
        });
    }
};
