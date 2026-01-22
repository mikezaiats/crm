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
        Schema::whenTableDoesntHaveColumn('webinar_guest_users', 'confirm_disclaimer', function (Blueprint $table) {
            $table->boolean('confirm_disclaimer')->after('account_manager')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::whenTableHasColumn('webinar_guest_users', 'confirm_disclaimer', function (Blueprint $table) {
            $table->dropColumn('confirm_disclaimer');
        });
    }
};
