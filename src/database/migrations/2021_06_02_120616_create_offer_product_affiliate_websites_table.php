<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOfferProductAffiliateWebsitesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('offer_product_affiliate_websites', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('offer_product_id');
            $table->foreign('offer_product_id')->references('id')->on('offer_products')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('affiliate_website_id');
            $table->foreign('affiliate_website_id')->references('id')->on('affiliate_websites')->onUpdate('cascade')->onDelete('cascade');

            $table->enum('status', [0, 1])->default(1);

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
        Schema::dropIfExists('offer_product_affiliate_websites');
    }
}
