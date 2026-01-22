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
        Schema::whenTableDoesntHaveColumn('contracts', 'offer_account_type_id', function (Blueprint $table) {
            $table->unsignedInteger('offer_account_type_id')->nullable()->after('instrument_id');
            $table->foreign('offer_account_type_id')->references('id')->on('offer_account_types');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropColumn('offer_account_type_id');
            $table->dropForeign('offer_account_type_id');
        });
    }
};
