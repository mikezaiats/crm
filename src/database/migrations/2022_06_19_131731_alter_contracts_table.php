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
        Schema::disableForeignKeyConstraints();

        Schema::whenTableDoesntHaveColumn('contracts', 'account_type_id', function (Blueprint $table) {
            $table->unsignedBigInteger('account_type_id')->after('instrument_id')->nullable();
            $table->foreign('account_type_id')->references('id')->on('account_types');
        });

        Schema::enableForeignKeyConstraints();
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
