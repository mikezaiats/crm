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
        Schema::whenTableDoesntHaveColumn('promotions', 'filters', function (Blueprint $table) {
            $table->json('filters')->after('enabled_by_default')->nullable();
        });

        DB::table('promotions')->whereNotNull('amount')->update([
            'filters' => DB::raw('JSON_SET(IFNULL(filters, JSON_OBJECT()), "$.amount", amount)'),
        ]);

        DB::table('promotions')->whereNotNull('after_deposit')->update([
            'filters' => DB::raw('JSON_SET(IFNULL(filters, JSON_OBJECT()), "$.after_deposit", after_deposit)'),
        ]);

        Schema::whenTableHasColumn('promotions', 'amount', function (Blueprint $table) {
            $table->dropColumn('amount');
        });

        Schema::whenTableHasColumn('promotions', 'after_deposit', function (Blueprint $table) {
            $table->dropColumn('after_deposit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::whenTableDoesntHaveColumn('promotions', 'after_deposit', function (Blueprint $table) {
            $table->boolean('after_deposit')->after('agent_app_ids')->nullable()->default(false);
        });

        Schema::whenTableDoesntHaveColumn('promotions', 'amount', function (Blueprint $table) {
            $table->string('amount')->after('after_deposit')->nullable();
        });

        DB::table('promotions')->update([
            'amount' => DB::raw('JSON_UNQUOTE(JSON_EXTRACT(filters, "$.amount"))'),
        ]);

        DB::table('promotions')->update([
            'after_deposit' => DB::raw('JSON_UNQUOTE(JSON_EXTRACT(filters, "$.after_deposit"))'),
        ]);

        Schema::whenTableHasColumn('promotions', 'filters', function (Blueprint $table) {
            $table->dropColumn('filters');
        });
    }
};
