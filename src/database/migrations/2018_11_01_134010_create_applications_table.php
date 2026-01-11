<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('app_type_id');
            $table->foreign('app_type_id')->references('id')->on('app_types');

            $table->enum('approved', ['0', '1', '2', '3'])->default('0')->nullable();
            $table->enum('completed', ['0', '1', '2', '3'])->default('0')->nullable();
            $table->boolean('disabled')->default(0);
            $table->integer('points')->default(0)->nullable();

            $table->json('profile_strength')->nullable();

            $table->unsignedInteger('affiliate_website_id')->nullable();
            $table->foreign('affiliate_website_id')->references('id')->on('affiliate_websites');

            $table->unsignedInteger('referral_id')->nullable();
            $table->foreign('referral_id')->references('id')->on('referrals');

            $table->string('referral_value_id')->nullable();

            $table->string('referral_hash')->unique()->nullable();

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
        Schema::dropIfExists('applications');
    }
}
