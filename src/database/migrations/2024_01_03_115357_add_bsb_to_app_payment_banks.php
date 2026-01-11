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
        Schema::table('app_payment_banks', function (Blueprint $table) {
            $table->renameColumn('swift_code_bsb', 'swift_code');
            $table->string('bsb_code')->nullable()->after('swift_code_bsb');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('app_payment_banks', function (Blueprint $table) {
            $table->dropColumn('bsb_code');
        });
    }
};
