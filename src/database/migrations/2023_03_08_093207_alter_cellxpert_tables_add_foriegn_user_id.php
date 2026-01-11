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
        Schema::connection('cellxpert')->table('registrations', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('ingotbrokers.applications');
            $table->unsignedInteger('lead_id')->nullable()->default(null)->change();
            $table->string('account_type')->nullable()->default(null)->change();
        });

        Schema::connection('cellxpert')->table('affiliates', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('ingotbrokers.applications');
        });

        Schema::connection('cellxpert')->table('transactions', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('ingotbrokers.applications');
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
