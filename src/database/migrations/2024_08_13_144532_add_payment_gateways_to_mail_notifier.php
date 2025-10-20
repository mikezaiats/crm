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
        Schema::table('mail_notifiers', function (Blueprint $table) {
            $table->json('payment_gateways')->nullable()->after('app_types');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mail_notifier', function (Blueprint $table) {
            $table->dropColumn('payment_gateways');
        });
    }
};
