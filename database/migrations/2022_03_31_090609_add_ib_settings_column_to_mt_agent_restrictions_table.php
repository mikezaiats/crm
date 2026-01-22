<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIbSettingsColumnToMtAgentRestrictionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('mt_agent_restrictions', function (Blueprint $table) {
            $table->json('ib_settings');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('mt_agent_restrictions', function (Blueprint $table) {
            $table->dropColumn('ib_settings');
        });
    }
}
