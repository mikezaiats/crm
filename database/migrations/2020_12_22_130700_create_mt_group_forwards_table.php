<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMtGroupForwardsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mt_group_forwards', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('old_mt_group_id');
            $table->foreign('old_mt_group_id')->references('id')->on('mt_groups')->onUpdate('cascade')->onDelete('cascade');
            $table->unsignedInteger('new_mt_group_id');
            $table->foreign('new_mt_group_id')->references('id')->on('mt_groups')->onUpdate('cascade')->onDelete('cascade');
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
        Schema::dropIfExists('mt_group_forwards');
    }
}
