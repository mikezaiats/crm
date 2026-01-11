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
        Schema::create('manaf_bank_account_lookups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('manaf_bank_lookup_id')->constrained('manaf_bank_lookups');
            $table->string('account_number')->nullable();
            $table->string('iban')->nullable();
            $table->string('currency')->default('JOD');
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
        Schema::dropIfExists('manaf_bank_account_lookups');
    }
};
