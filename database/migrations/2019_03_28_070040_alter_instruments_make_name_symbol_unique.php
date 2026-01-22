<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class AlterInstrumentsMakeNameSymbolUnique extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //Remove duplicate instruments on Local machines only, this to be done manually on Production
        if (config('app.env') == 'local') {
            DB::statement(
                <<<'SQL'
                DELETE
                    i1
                FROM
                    instruments AS i1
                INNER JOIN
                    instruments AS i2
                WHERE
                    i1.id > i2.id and
                    i1.name = i2.name and
                    i1.symbol = i2.symbol
                SQL
            );
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
