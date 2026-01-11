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
        Schema::table('flag_types', function (Blueprint $table) {
            // Drop the foreign key constraint first
            $table->dropForeign(['admin_user_id']);

            // Make the column nullable
            $table->unsignedInteger('admin_user_id')->nullable()->change();

            // Re-add the foreign key constraint
            $table->foreign('admin_user_id')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('flag_type_logs', function (Blueprint $table) {
            // Drop the foreign key constraint first
            $table->dropForeign(['admin_user_id']);

            // Make the column nullable
            $table->unsignedInteger('admin_user_id')->nullable()->change();

            // Re-add the foreign key constraint
            $table->foreign('admin_user_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flag_types', function (Blueprint $table) {
            // Drop the foreign key constraint
            $table->dropForeign(['admin_user_id']);

            // Make the column non-nullable again
            $table->unsignedInteger('admin_user_id')->nullable(false)->change();

            // Re-add the original foreign key constraint
            $table->foreign('admin_user_id')->references('id')->on('users');
        });

        Schema::table('flag_type_logs', function (Blueprint $table) {
            // Drop the foreign key constraint
            $table->dropForeign(['admin_user_id']);

            // Make the column non-nullable again
            $table->unsignedInteger('admin_user_id')->nullable(false)->change();

            // Re-add the original foreign key constraint
            $table->foreign('admin_user_id')->references('id')->on('users');
        });
    }
};
