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
        Schema::table('mt_groups_shared', function (Blueprint $table) {
            $table->unsignedInteger('mt_account_id')->nullable()->change();

            $table->unsignedInteger('application_id')->nullable()->after('mt_group_id');
            $table->foreign('application_id')->on('applications')->references('id')->onDelete('cascade')->onUpdate('cascade');
        });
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
