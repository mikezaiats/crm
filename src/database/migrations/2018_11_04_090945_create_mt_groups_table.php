<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMtGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mt_groups', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('mt_account_id')->nullable();
            $table->foreign('mt_account_id')->references('id')->on('mt_accounts')->onUpdate('cascade')->onDelete('cascade');

            $table->enum('account_type', ['demo', 'real', 'agent', 'cash']);

            $table->unsignedInteger('trading_platform_id');
            $table->foreign('trading_platform_id')->references('id')->on('trading_platforms')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('currency_id');
            $table->foreign('currency_id')->references('id')->on('currencies')->onUpdate('cascade')->onDelete('cascade');

            $table->string('number');
            $table->string('name');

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
        Schema::dropIfExists('mt_groups');
    }
}
