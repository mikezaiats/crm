<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::whenTableDoesntHaveColumn('manaf_bank_account_lookups', 'manaf_bank_account_id', function (Blueprint $table) {
            $table->unsignedBigInteger('manaf_bank_account_id')->nullable()->after('id');
        });

        DB::statement('UPDATE manaf_bank_account_lookups SET manaf_bank_account_id = id');

        Schema::table('manaf_bank_account_lookups', function (Blueprint $table) {
            $table->unsignedBigInteger('manaf_bank_account_id')
                ->nullable(false)
                ->change();
        });

        // drop id and recreate as primary key
        Schema::table('manaf_bank_account_lookups', function (Blueprint $table) {
            $table->dropColumn('id');
        });

        Schema::table('manaf_bank_account_lookups', function (Blueprint $table) {
            $table->id();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
