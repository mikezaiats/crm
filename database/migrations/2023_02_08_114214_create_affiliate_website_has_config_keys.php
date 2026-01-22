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
        Schema::create('affiliate_website_has_config_keys', function (Blueprint $table) {
            $table->unsignedInteger('affiliate_website_id');
            $table->foreignIdFor(\App\Models\AffiliateWebsiteConfigKey::class, 'key_id')->constrained(
                'affiliate_website_config_keys'
            )->cascadeOnDelete();
            $table->text('value');
            $table->foreign('affiliate_website_id')->references('id')->on('affiliate_websites')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('affiliate_website_has_config_keys');
    }
};
