<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('campaign_lead_temporaries', function (Blueprint $table) {
            $table->increments('id');
            $table->string('campaign_name');
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->date('birthdate')->nullable();
            $table->string('city')->nullable();
            $table->unsignedInteger('country_id')->nullable();
            $table->foreign('country_id')->references('id')->on('countries')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
            $table->ipAddress('ip_address');
            $table->unsignedInteger('referral_id')->nullable();
            $table->foreign('referral_id')->references('id')->on('referrals')->onDelete('cascade')->onUpdate('cascade');
            $table->text('message')->nullable();
            $table->unsignedInteger('account_manager')->nullable();
            $table->foreign('account_manager')->references('id')->on('applications')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedInteger('affiliate_website_id')->nullable();
            $table->foreign('affiliate_website_id')->references('id')->on('affiliate_websites')->onDelete('cascade')->onUpdate('cascade');
            $table->tinyInteger('status')->default(0);
            $table->json('utm_data')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaign_lead_temporaries');
    }
};
