<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterIbOffersAddAccountsLimit extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ib_offers', function (Blueprint $table) {
            $table->dropColumn('market_experience_id');
            $table->dropColumn('expected_clients_id');
            $table->dropColumn('expected_equities_id');
            $table->string('accounts_limit')->after('offer_document')->default(100);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ib_offers', function (Blueprint $table) {
        });
    }
}
