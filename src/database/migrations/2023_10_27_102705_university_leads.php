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
        Schema::create('university_leads', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone_number');
            $table->tinyInteger('id_type');
            $table->string('id_number');
            $table->string('university_id_number');
            $table->foreignId('university_id')->references('id')->on('universities')->onUpdate('cascade')->onDelete('cascade');
            $table->string('id_image')->nullable();
            $table->string('university_id_image')->nullable();
            $table->string('ip_address')->nullable();
            $table->tinyInteger('status')->default(0);
            $table->string('campaign_name')->nullable();
            $table->string('promo_code')->nullable();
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
    }
};
