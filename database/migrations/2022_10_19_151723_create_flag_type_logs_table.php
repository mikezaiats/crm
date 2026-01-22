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
        Schema::create('flag_type_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('admin_user_id');
            $table->unsignedBigInteger('flag_type_id');
            $table->foreign('flag_type_id')->references('id')->on('flag_types')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('admin_user_id')->references('id')->on('users');
            $table->string('title');
            $table->text('comment');
            $table->morphs('model');
            $table->string('attachment')->nullable();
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
        Schema::dropIfExists('flag_type_logs');
    }
};
