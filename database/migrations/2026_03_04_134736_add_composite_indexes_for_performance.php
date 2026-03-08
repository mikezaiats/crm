<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->index(['application_id', 'deleted_at'], 'users_app_id_deleted_at_idx');
            $table->index(['application_id', 'role_id', 'deleted_at'], 'users_app_id_role_id_deleted_at_idx');
        });

        Schema::table('disabled_applications', function (Blueprint $table) {
            $table->index(['application_id', 'deleted_at'], 'disabled_apps_app_id_deleted_at_idx');
        });

        Schema::table('archived_applications', function (Blueprint $table) {
            $table->index(['application_id', 'deleted_at'], 'archived_apps_app_id_deleted_at_idx');
        });

        Schema::table('suspended_applications', function (Blueprint $table) {
            $table->index(['application_id', 'deleted_at'], 'suspended_apps_app_id_deleted_at_idx');
        });

        Schema::table('user_login_logs', function (Blueprint $table) {
            $table->index(['application_id', 'id'], 'ull_app_id_id_idx');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_app_id_deleted_at_idx');
            $table->dropIndex('users_app_id_role_id_deleted_at_idx');
        });

        Schema::table('disabled_applications', function (Blueprint $table) {
            $table->dropIndex('disabled_apps_app_id_deleted_at_idx');
        });

        Schema::table('archived_applications', function (Blueprint $table) {
            $table->dropIndex('archived_apps_app_id_deleted_at_idx');
        });

        Schema::table('suspended_applications', function (Blueprint $table) {
            $table->dropIndex('suspended_apps_app_id_deleted_at_idx');
        });

        Schema::table('user_login_logs', function (Blueprint $table) {
            $table->dropIndex('ull_app_id_id_idx');
        });
    }
};
