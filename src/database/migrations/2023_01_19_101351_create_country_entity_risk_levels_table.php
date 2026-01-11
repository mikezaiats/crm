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
        Schema::create('country_entity_risk_levels', function (Blueprint $table) {
            $table->id();

            $table->unsignedInteger('country_id')->nullable();
            $table->foreign('country_id')->references('id')->on('countries')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('affiliate_website_id');
            $table->foreign('affiliate_website_id')->references('id')->on('affiliate_websites')->onUpdate('cascade')->onDelete('cascade');

            $table->enum('risk_level', ['1', '2', '3', '4'])->default('1');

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
        Schema::dropIfExists('country_entity_risk_levels');
    }
};
