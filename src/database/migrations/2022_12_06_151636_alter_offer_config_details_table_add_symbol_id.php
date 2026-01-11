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
        Schema::table('offer_config_details', function (Blueprint $table) {
            $table->unsignedInteger('security_id')->nullable()->change();
            $table->unsignedInteger('symbol_id')->nullable()->after('security_id');
            $table->foreign('symbol_id')->references('id')->on('symbols')->cascadeOnUpdate()->cascadeOnDelete();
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
