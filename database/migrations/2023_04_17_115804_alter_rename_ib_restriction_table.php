<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('mt_agent_restrictions', function (Blueprint $table) {
            $table->json('permissions')->after('settings')->nullable();
            $table->json('ib_permissions')->after('ib_settings')->nullable();
            $table->renameColumn('settings', 'restrictions');
            $table->renameColumn('ib_settings', 'ib_restrictions');
        });

        Schema::table('mt_agent_restrictions', function (Blueprint $table) {
            $table->json('restrictions')->nullable()->change();
        });

        Schema::rename('mt_agent_restrictions', 'mt_agent_settings');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
};
