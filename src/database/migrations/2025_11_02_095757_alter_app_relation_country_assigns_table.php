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
        Schema::table('app_relation_country_assigns', function (Blueprint $table) {
            $table->json('acquisition_app_ids')->nullable()->after('parent_app_id');
            $table->json('retention_app_ids')->nullable()->after('acquisition_app_ids');
        });

        // Copy existing application_ids values into acquisition_app_ids
        DB::table('app_relation_country_assigns')->update([
            'acquisition_app_ids' => DB::raw('application_ids'),
        ]);

        // remove the old column
        Schema::table('app_relation_country_assigns', function (Blueprint $table) {
            $table->dropColumn('application_ids');
            $table->dropColumn('mt_group_ids');
        });
    }

    public function down(): void
    {
    }
};
