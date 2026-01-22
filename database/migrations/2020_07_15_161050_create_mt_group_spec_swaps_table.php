<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMtGroupSpecSwapsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mt_group_spec_swaps', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('mt_group_spec_id');
            $table->foreign('mt_group_spec_id')->references('id')->on('mt_group_specs')->onUpdate('cascade')->onDelete('cascade');
            $table->string('symbol');
            $table->string('grace_period');
            $table->string('storage_fee');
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
        Schema::dropIfExists('mt_group_spec_swaps');
    }
}
