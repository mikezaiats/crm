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
        Schema::table('applications', function (Blueprint $table) {
            $table->index('deleted_at');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index('deleted_at');
        });

        Schema::table('archived_applications', function (Blueprint $table) {
            $table->index('deleted_at');
        });

        Schema::table('suspended_applications', function (Blueprint $table) {
            $table->index('deleted_at');
        });

        Schema::table('disabled_applications', function (Blueprint $table) {
            $table->index('deleted_at');
        });

        Schema::table('translations', function (Blueprint $table) {
            $table->index('deleted_at');
        });

        Schema::table('affiliate_websites', function (Blueprint $table) {
            $table->index('deleted_at');
        });

        Schema::table('affiliate_website_configs', function (Blueprint $table) {
            $table->index('deleted_at');
        });

        Schema::table('affiliate_website_translatable_configs', function (Blueprint $table) {
            $table->index('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('main_tables', function (Blueprint $table) {
        });
    }
};
