<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSecuritySymbolGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('security_symbol_groups', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('security_id');
            $table->foreign('security_id')->references('id')->on('securities')->onDelete('cascade')->onUpdate('cascade');

            $table->unsignedInteger('symbol_group_id');
            $table->foreign('symbol_group_id')->references('id')->on('symbol_groups')->onDelete('cascade')->onUpdate('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('security_symbol_groups');
    }
}
