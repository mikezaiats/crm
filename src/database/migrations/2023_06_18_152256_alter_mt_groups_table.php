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
        Schema::whenTableDoesntHaveColumn('mt_groups', 'default_balance', function (Blueprint $table) {
            $table->string('default_balance')->nullable()->after('balances');
        });

        Schema::whenTableDoesntHaveColumn('mt_groups', 'default_on_register', function (Blueprint $table) {
            $table->boolean('default_on_register')->default(false)->after('allow_leverage_on_reg');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::whenTableHasColumn('mt_groups', 'default_balance', function (Blueprint $table) {
            $table->dropColumn('default_balance');
        });

        Schema::whenTableHasColumn('mt_groups', 'default_on_register', function (Blueprint $table) {
            $table->dropColumn('default_on_register');
        });
    }
};
