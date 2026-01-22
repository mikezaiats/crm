<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::table('user_verifications')->truncate();

        Schema::table('user_verifications', function (Blueprint $table) {
            $table->dropColumn('code');
            $table->timestamp('phone_verified_at')->nullable()->after('user_id');
            $table->timestamp('email_verified_at')->nullable()->after('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
