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
        Schema::table('bank_transfer_specs', function (Blueprint $table) {
            $table->renameColumn('swift_bsb_bic', 'swift_code');
            $table->enum('bsb_code', ['0', '1'])->nullable()->default('0')->after('account_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
