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
        Schema::create('mail_notifiers', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('message');
            $table->json('websites')->nullable();
            $table->json('countries')->nullable();
            $table->json('app_types')->nullable();
            $table->enum('status', ['0', '1'])->default('0');
            $table->json('filters')->nullable();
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
        Schema::dropIfExists('mail_notifiers');
    }
};
