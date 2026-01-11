<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasColumn('tickets', 'closed_by')) {
            DB::statement('ALTER TABLE tickets DROP CONSTRAINT tickets_closed_by_foreign;');
            Schema::table('tickets', function (Blueprint $table) {
                $table->dropColumn('closed_by');
            });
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
};
