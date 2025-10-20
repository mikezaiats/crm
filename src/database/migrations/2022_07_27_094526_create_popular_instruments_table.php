<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePopularInstrumentsTable extends Migration
{
    public function up()
    {
        Schema::create('popular_instruments', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('instrument_id')->unique();
            $table->foreign('instrument_id')->references('id')->on('instruments');
            $table->boolean('active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('popular_instruments');
    }
}
