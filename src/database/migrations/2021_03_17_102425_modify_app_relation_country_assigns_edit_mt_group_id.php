<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ModifyAppRelationCountryAssignsEditMtGroupId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('app_relation_country_assigns', function (Blueprint $table) {
            DB::statement('ALTER TABLE `app_relation_country_assigns` DROP FOREIGN KEY `app_relation_country_assigns_mt_group_id_foreign`;');
            DB::statement('ALTER TABLE `app_relation_country_assigns` DROP INDEX `app_relation_country_assigns_mt_group_id_foreign`;');
            $table->renameColumn('mt_group_id', 'mt_group_ids');
        });

        Schema::table('app_relation_country_assigns', function (Blueprint $table) {
            $table->json('mt_group_ids')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('app_relation_country_assigns', function (Blueprint $table) {
        });
    }
}
