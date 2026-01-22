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
        Schema::table('applications', function (Blueprint $table) {
            $table->string('referral_hash')->charset('utf8mb4')->collation('utf8mb4_general_ci')->change();
        });

        Schema::table('affiliate_link_keywords', function (Blueprint $table) {
            $table->string('keyword')->charset('utf8mb4')->collation('utf8mb4_general_ci')->change();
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
