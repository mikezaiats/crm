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
        Schema::dropIfExists('manaf_logs');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (!Schema::hasTable('manaf_logs')) {
            Schema::create('manaf_logs', function (Blueprint $table) {
                $table->id();
                $table->string('class');
                $table->string('method');
                $table->string('message');
                $table->text('body');
                $table->timestamps();
            });
        }
    }
};
