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
        if (!Schema::hasTable('trading_servers')) {
            Schema::create('trading_servers', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('type');
                $table->unsignedInteger('limit');
                $table->string('prefix');
                $table->unsignedInteger('trading_platform_id');
                $table->timestamp('activated_at')->nullable();
                $table->timestamps();
                $table->softDeletes();
                $table->foreign('trading_platform_id')->references('id')->on('trading_platforms')->cascadeOnDelete()->cascadeOnUpdate();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('trading_servers');
    }
};
