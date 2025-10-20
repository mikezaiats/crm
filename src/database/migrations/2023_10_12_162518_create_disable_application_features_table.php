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
        Schema::create('disable_application_features', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('application_id');
            $table->foreign('application_id')->references('id')->on('applications')->cascadeOnDelete()->cascadeOnUpdate();
            $table->unsignedInteger('app_feature_type_id');
            $table->foreign('app_feature_type_id')->references('id')->on('disable_application_feature_types')->cascadeOnDelete()->cascadeOnUpdate();
            $table->text('comment')->nullable();
            $table->unsignedInteger('executed_by')->nullable();
            $table->foreign('executed_by')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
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
        Schema::dropIfExists('disable_application_features');
    }
};
