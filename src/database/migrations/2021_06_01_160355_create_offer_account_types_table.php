<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOfferAccountTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('offer_account_types', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('min_deposit');

            $table->unsignedInteger('affiliate_website_id');
            $table->foreign('affiliate_website_id')->references('id')->on('affiliate_websites')->onUpdate('cascade')->onDelete('cascade');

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
        Schema::dropIfExists('offer_account_types');
    }
}
