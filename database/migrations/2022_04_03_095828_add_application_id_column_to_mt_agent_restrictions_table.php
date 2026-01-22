<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddApplicationIdColumnToMtAgentRestrictionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('mt_agent_restrictions', function (Blueprint $table) {
            $table->unsignedInteger('application_id')->unsigned()->index()->nullable()->default(null);
            $table->foreign('application_id')->references('id')->on('applications');
            $table->unsignedInteger('mt_account_id')->nullable()->default(null)->change();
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
            $table->dropColumn('application_id');
        });
    }
}
