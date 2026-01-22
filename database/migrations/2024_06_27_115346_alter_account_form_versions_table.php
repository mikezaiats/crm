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
        Schema::whenTableDoesntHaveColumn('account_form_versions', 'filters', function (Blueprint $table) {
            $table->json('filters')->nullable()->after('status');
        });

        Schema::table('account_form_versions', function (Blueprint $table) {
            $table->text('changes_description')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::whenTableHasColumn('account_form_versions', 'filters', function (Blueprint $table) {
            $table->dropColumn('filters');
        });
    }
};
