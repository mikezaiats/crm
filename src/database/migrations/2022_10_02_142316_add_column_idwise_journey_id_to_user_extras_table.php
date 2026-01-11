<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up()
    {
        Schema::table('user_extras', function (Blueprint $table) {
            // add column idwise_journey_id after documents_verification_passed
            $table->string('idwise_journey_id')->nullable()->after('documents_verification_passed');
        });
    }

    public function down()
    {
        Schema::table('user_extras', function (Blueprint $table) {
            $table->dropColumn('idwise_journey_id');
        });
    }
};
