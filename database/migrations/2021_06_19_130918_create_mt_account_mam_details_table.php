<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMtAccountMamDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mt_account_mam_details', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('mt_account_id');
            $table->foreign('mt_account_id')->references('id')->on('mt_accounts')->onUpdate('cascade')->onDelete('cascade');
            $table->string('frequency');
            $table->string('commission_fees');
            $table->string('performance_fees');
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
        Schema::dropIfExists('mt_account_mam_details');
    }
}
