<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSiteBankingDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('site_banking_details', function (Blueprint $table) {
            $table->increments('id');
            $table->string('beneficiary_bank')->nullable();
            $table->string('beneficiary_account_number')->nullable();
            $table->string('bank_address')->nullable();
            $table->string('beneficiary_name')->nullable();
            $table->string('swift_code')->nullable();
            $table->string('trading_account_bsb')->nullable();
            $table->unsignedInteger('currency_id');
            $table->foreign('currency_id')->references('id')->on('currencies')->onUpdate('cascade')->onDelete('cascade');
            $table->json('websites')->nullable();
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
        Schema::dropIfExists('site_banking_details');
    }
}
