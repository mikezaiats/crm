<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOfferUserProductSectionDefaultDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('offer_user_product_section_default_details', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('offer_account_type_id');
            $table->foreign('offer_account_type_id', 'offer_user_default_account_type_foreign')->references('id')->on('offer_account_types')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('offer_section_id');
            $table->foreign('offer_section_id', 'offer_user_default_account_section_foreign')->references('id')->on('offer_sections')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('offer_details_id');
            $table->foreign('offer_details_id', 'offer_user_default_details_foreign')->references('id')->on('offer_product_section_default_details')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('offer_product_website_id');
            $table->foreign('offer_product_website_id', 'offer_user_default_website_foreign')->references('id')->on('offer_product_affiliate_websites')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('offer_id');
            $table->foreign('offer_id', 'offer_user_default_offer_foreign')->references('id')->on('offers')->onUpdate('cascade')->onDelete('cascade');

            $table->string('value');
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
        Schema::dropIfExists('offer_user_product_section_default_details');
    }
}
