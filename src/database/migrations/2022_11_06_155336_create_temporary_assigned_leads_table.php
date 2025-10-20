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
        Schema::create('temporary_assigned_leads', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('from_id');
            $table->foreign('from_id')->references('id')->on('applications')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedInteger('to_id');
            $table->foreign('to_id')->references('id')->on('applications')->cascadeOnUpdate()->cascadeOnDelete();
            $table->dateTime('from_date');
            $table->dateTime('to_date');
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
        Schema::dropIfExists('temporary_assigned_leads');
    }
};
