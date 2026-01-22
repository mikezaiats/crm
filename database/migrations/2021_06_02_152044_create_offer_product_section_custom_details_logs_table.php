<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOfferProductSectionCustomDetailsLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('offer_product_section_custom_details_logs', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('offer_id');
            $table->foreign('offer_id')->references('id')->on('offers')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('offer_account_type_id');
            $table->foreign('offer_account_type_id', 'offer_product_custom_details_type_id_fk')->references('id')->on('offer_account_types')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('offer_section_id');
            $table->foreign('offer_section_id', 'offer_product_custom_details_section_id_fk')->references('id')->on('offer_sections')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('offer_product_website_id');
            $table->foreign('offer_product_website_id', 'offer_product_custom_details_website_id_fk')->references('id')->on('offer_product_affiliate_websites')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('offer_product_section_custom_detail_id');
            $table->foreign('offer_product_section_custom_detail_id', 'offer_product_custom_details_detail_id_fk')->references('id')->on('offer_product_section_custom_details')->onUpdate('cascade')->onDelete('cascade');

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
        Schema::dropIfExists('offer_product_section_custom_details_logs');
    }
}
