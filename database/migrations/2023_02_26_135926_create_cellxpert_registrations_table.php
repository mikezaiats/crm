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
        Schema::connection('cellxpert')->create('registrations', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('lead_id');
            $table->unsignedInteger('user_additional_id')->nullable()->default(null);
            $table->string('cxd');
            $table->unsignedInteger('affiliate_id')->nullable()->default(null);
            $table->string('status')->nullable()->default(null);
            $table->string('account_type')->nullable()->default(null);
            $table->timestamp('registration_date');
            $table->timestamp('last_modification_date');
            $table->string('country_iso', 3);
            $table->string('ip_address')->nullable()->default(null);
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
        Schema::connection('cellxpert')->dropIfExists('registrations');
    }
};
