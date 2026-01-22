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
        Schema::create('covering_mt_accounts', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('covered_mt_account_id');
            $table->foreign('covered_mt_account_id')->references('id')->on('mt_accounts')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('covering_mt_account_id');
            $table->foreign('covering_mt_account_id')->references('id')->on('mt_accounts')->onUpdate('cascade')->onDelete('cascade');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('covering_mt_accounts');
    }
};
