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
        Schema::dropDatabaseIfExists('cellxpert');
        Schema::createDatabase('cellxpert');

        Schema::connection('cellxpert')->create('leads', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('lead_id');
            $table->string('cxd');
            $table->unsignedInteger('affiliate_id')->nullable()->default(null);
            $table->string('status')->nullable()->default(null);
            $table->timestamp('registration_date');
            $table->timestamp('last_modification_date');
            $table->string('country_iso', 3);
            $table->string('ip_address');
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
        Schema::connection('cellxpert')->dropIfExists('leads');
    }
};
