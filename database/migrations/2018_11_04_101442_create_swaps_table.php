<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSwapsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('swaps', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('swap_category_id');
            $table->foreign('swap_category_id')->references('id')->on('swap_categories')->onUpdate('cascade')->onDelete('cascade');
            $table->unsignedInteger('instrument_id');
            $table->foreign('instrument_id')->references('id')->on('instruments');
            $table->string('long');
            $table->string('short');
            $table->json('websites')->nullable();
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
        Schema::dropIfExists('swaps');
    }
}
