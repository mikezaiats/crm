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
        Schema::create('cellxpert_default_rules', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('app_type_id');
            $table->foreign('app_type_id')->references('id')->on('app_types');
            $table->json('country_ids');
            $table->integer('affiliate_id');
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
        Schema::dropIfExists('cellxpert_default_rules');
    }
};
