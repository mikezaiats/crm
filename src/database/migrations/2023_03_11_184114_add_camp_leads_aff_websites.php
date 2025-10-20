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
        Schema::table('campaign_leads', function (Blueprint $table) {
            $table->tinyInteger('status')->after('message')->default(0)->nullable();

            $table->unsignedInteger('affiliate_website_id')->after('message')->nullable();
            $table->foreign('affiliate_website_id')->references('id')->on('affiliate_websites')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('account_manager')->after('message')->nullable();
            $table->foreign('account_manager')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
};
