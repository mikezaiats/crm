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
        Schema::whenTableDoesntHaveColumn('seminars', 'affiliate_website_id', function (Blueprint $table) {
            $table->unsignedInteger('affiliate_website_id')->after('name')->nullable();
            $table->foreign('affiliate_website_id')->references('id')->on('affiliate_websites');
        });

        Schema::whenTableDoesntHaveColumn('seminars', 'language_id', function (Blueprint $table) {
            $table->unsignedInteger('language_id')->after('affiliate_website_id')->nullable();
            $table->foreign('language_id')->references('id')->on('languages');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('seminars', function (Blueprint $table) {
        });
    }
};
