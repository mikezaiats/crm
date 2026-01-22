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
        Schema::connection('cellxpert')->create('deals', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('position_id');
            $table->string('symbol')->nullable()->default(null);
            $table->string('volume');
            $table->string('lot_volume')->nullable()->default(null);
            $table->string('spread')->nullable()->default(null);
            $table->timestamp('close_date');
            $table->timestamp('open_date')->nullable()->default(null);
            $table->string('base_currency', 3)->nullable()->default(null);
            $table->string('pl')->nullable()->default(null);
            $table->string('trading_group')->nullable()->default(null);
            $table->string('status')->nullable()->default(null);
            $table->string('type')->nullable()->default(null);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('cellxpert')->dropIfExists('deals');
    }
};
