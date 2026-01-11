<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterProductCategoriesDeleteComomns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_categories', function (Blueprint $table) {
            $table->dropForeign('product_categories_currency_id_foreign');
            $table->dropColumn('spread');
            $table->dropColumn('trading_time');
            $table->dropColumn('currency_id');
            $table->dropColumn('short_margin_fees');
            $table->dropColumn('long_margin_fees');
            $table->dropColumn('trading_platform');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_categories', function (Blueprint $table) {
        });
    }
}
