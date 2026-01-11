<?php

use App\Models\Swap;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterSwapsTableRemoveLongShort extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('swaps', function (Blueprint $table) {
            Swap::query()->truncate();

            $table->dropForeign('swaps_instrument_id_foreign');
            $table->dropColumn('instrument_id');
            $table->dropColumn('long');
            $table->dropColumn('short');
            $table->text('symbol')->after('swap_category_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('swaps', function (Blueprint $table) {
        });
    }
}
