<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AppOpportunityOptions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_opportunity_options', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedInteger('opportunity_option_id');
            $table->foreign('opportunity_option_id')->references('id')->on('opportunity_options')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('application_id');
            $table->foreign('application_id')->references('id')->on('applications')->onUpdate('cascade')->onDelete('cascade');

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
        Schema::dropIfExists('app_opportunity_options');
    }
}
