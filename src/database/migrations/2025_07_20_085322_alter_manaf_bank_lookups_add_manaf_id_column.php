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
        Schema::table('manaf_bank_lookups', function (Blueprint $table) {
            $table->unsignedBigInteger('manaf_bank_id')->nullable()->after('id');
        });

        DB::statement('UPDATE manaf_bank_lookups SET manaf_bank_id = id');

        Schema::table('manaf_bank_lookups', function (Blueprint $table) {
            $table->unsignedBigInteger('manaf_bank_id')
                ->nullable(false)
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
