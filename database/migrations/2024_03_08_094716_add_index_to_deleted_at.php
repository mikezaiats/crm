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
        Schema::table('mt_groups', function (Blueprint $table) {
            $table->index('deleted_at');
        });

        Schema::table('mt_accounts', function (Blueprint $table) {
            $table->index('deleted_at');
        });

        Schema::table('account_forms', function (Blueprint $table) {
            $table->index('deleted_at');
        });

        Schema::table('user_extras', function (Blueprint $table) {
            $table->index('deleted_at');
        });

        Schema::table('app_types', function (Blueprint $table) {
            $table->index('deleted_at');
        });

        Schema::table('app_relations', function (Blueprint $table) {
            $table->index('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
