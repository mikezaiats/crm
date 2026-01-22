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
        if (!Schema::hasColumn('mt_agent_restrictions', 'exception_group_ids')) {
            Schema::table('mt_agent_restrictions', function (Blueprint $table) {
                $table->json('exception_group_ids')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('mt_agent_restrictions', 'exception_group_ids')) {
            Schema::table('mt_agent_restrictions', function (Blueprint $table) {
                $table->dropColumn(['exception_group_ids']);
            });
        }
    }
};
