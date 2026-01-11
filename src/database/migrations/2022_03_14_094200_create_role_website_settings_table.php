<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRoleWebsiteSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('role_website_settings', function (Blueprint $table) {
            $table->unsignedInteger('role_id');
            $table->unsignedInteger('website_id');
            $table->string('notify_email');

            $table->foreign('role_id')->on('micro_roles')->references('id')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('website_id')->on('affiliate_websites')->references('id')->cascadeOnDelete()->cascadeOnUpdate();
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
        Schema::dropIfExists('role_website_settings');
    }
}
