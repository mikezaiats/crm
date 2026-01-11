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
        Schema::table('app_offers', function (Blueprint $table) {
            $table->unsignedInteger('offer_terms_id')->after('deduct_scalping')->nullable();
            $table->foreign('offer_terms_id')->references('id')->on('offer_terms');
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
