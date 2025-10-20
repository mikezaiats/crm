<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAffiliateWebsiteExceptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('affiliate_website_exceptions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('affiliate_website_id');
            $table->foreign('affiliate_website_id')->references('id')->on('affiliate_websites')->onDelete('cascade')->onUpdate('cascade');
            $table->json('country_ids');
            $table->unsignedInteger('redirect_affiliate_website_id');
            $table->foreign('redirect_affiliate_website_id', 'aff_website_exceptions_redirect_aff_website_id_fk')->references('id')->on('affiliate_websites')->onDelete('cascade')->onUpdate('cascade');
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
        Schema::dropIfExists('affiliate_website_exceptions');
    }
}
