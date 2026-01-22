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
        Schema::whenTableDoesntHaveColumn('regulation_entities', 'allowed_entities', function (Blueprint $table) {
            $table->json('allowed_entities')
                ->after('country_ids')
                ->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::whenTableHasColumn('regulation_entities', 'allowed_entities', function (Blueprint $table) {
            $table->dropColumn('allowed_entities');
        });
    }
};
