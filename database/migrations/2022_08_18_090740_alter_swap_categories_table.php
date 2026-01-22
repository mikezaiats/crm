<?php

use Illuminate\Support\Facades\DB;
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
        Schema::whenTableDoesntHaveColumn('swap_categories', 'swap_type', function (Blueprint $table) {
            $table->smallInteger('swap_type')->after('websites')->nullable();
        });

        DB::update('UPDATE swap_categories SET swap_type = 1 WHERE `name` IN ("UK Stocks", "Germany Stocks", "ETFs", "UK Stocks", "US Stocks", "France Stocks" , "Germany Stocks")');
        DB::update('UPDATE swap_categories SET swap_type = 2 WHERE `name` IN ("cryptocurrencies", "Currencies", "Metals", "Spot Indices", "Energies")');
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
