<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterOrdersTableAddEmailTagId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('email_tags', function (Blueprint $table) {
            $table->unsignedInteger('id')->change();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedInteger('email_tag_id')->after('comment')->nullable();
            $table->foreign('email_tag_id')->references('id')->on('email_tags')->onDelete('cascade')->onUpdate('cascade');
        });

        Schema::table('order_logs', function (Blueprint $table) {
            $table->unsignedInteger('email_tag_id')->after('comment')->nullable();
            $table->foreign('email_tag_id')->references('id')->on('email_tags')->onDelete('cascade')->onUpdate('cascade');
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
}
