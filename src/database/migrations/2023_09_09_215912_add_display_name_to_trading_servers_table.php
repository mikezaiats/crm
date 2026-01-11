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
        Schema::whenTableDoesntHaveColumn('trading_servers', 'display_name', function (Blueprint $table) {
            $table->string('display_name')
                ->after('name')
                ->nullable();
        });

        if (Schema::hasColumn('trading_servers', 'display_name')) {
            \DB::statement('UPDATE trading_servers SET display_name = name');
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::whenTableHasColumn('trading_servers', 'display_name', function (Blueprint $table) {
            $table->dropColumn('display_name');
        });
    }
};
