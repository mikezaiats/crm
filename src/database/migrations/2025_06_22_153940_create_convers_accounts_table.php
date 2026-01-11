<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('convers_accounts', function (Blueprint $table) {
            $table->increments('id');

            $table->foreign('application_id')->references('id')->on('applications');
            $table->unsignedInteger('application_id')->nullable();

            $table->string('phone_number')->unique();

            $table->timestamps();

            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('convers_accounts');
    }
};
