<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up()
    {
        Schema::table('user_extras', function (Blueprint $table) {
            // add column before created_at
            $table->boolean('documents_verification_passed')->default(false)->after('experience_level');
        });
    }

    public function down()
    {
        Schema::table('user_extras', function (Blueprint $table) {
            $table->dropColumn('documents_verification_passed');
        });
    }
};
