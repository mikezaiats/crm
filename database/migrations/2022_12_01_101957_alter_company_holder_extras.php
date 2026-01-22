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
        Schema::table('company_holders_owners_extras', function (Blueprint $table) {
            $table->date('issue_date')->change()->nullable();
            $table->date('expiry_date')->change()->nullable();
            $table->unsignedInteger('province_id')->change()->nullable();
            $table->string('city')->change()->nullable();
            $table->string('occupation')->change()->nullable();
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
