<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterUserJscsAddRealBeneficiaryName extends Migration
{
    public function up()
    {
        Schema::table('user_jscs', function (Blueprint $table) {
            $table->string('real_beneficiary_name')->after('trading_on_behalf')->nullable();
        });
    }

    public function down()
    {
    }
}
