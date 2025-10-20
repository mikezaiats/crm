<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrackAffiliateLinksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('track_affiliate_links', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('mt_group_id')->nullable();
            $table->foreign('mt_group_id')->references('id')->on('mt_groups')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedInteger('application_id');
            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade')->onUpdate('cascade');
            $table->ipAddress('ip_address')->nullable();
            $table->integer('count');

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
        Schema::dropIfExists('track_affiliate_links');
    }
}
