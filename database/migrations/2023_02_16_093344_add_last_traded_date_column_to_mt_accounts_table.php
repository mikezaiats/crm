<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up()
    {
        Schema::table('mt_accounts', function (Blueprint $table) {
            $table->timestamp('last_traded_date')->nullable()->after('disabled');
        });
    }

    public function down()
    {
        Schema::table('mt_accounts', function (Blueprint $table) {
            $table->dropColumn('last_traded_date');
        });
    }
};
