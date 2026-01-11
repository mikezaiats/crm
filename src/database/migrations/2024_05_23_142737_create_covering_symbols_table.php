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
        Schema::create('covering_symbols', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('covering_mt_account_id');
            $table->foreign('covering_mt_account_id')->references('id')->on('mt_accounts')->onUpdate('cascade')->onDelete('cascade');
            $table->json('fifty_covered_symbol_ids')->nullable();
            $table->json('excluded_symbol_ids')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('covering_symbols');
    }
};
