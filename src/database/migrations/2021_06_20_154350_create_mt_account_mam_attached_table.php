<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMtAccountMamAttachedTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mt_account_mam_attacheds', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('mt_account_id');
            $table->foreign('mt_account_id')->references('id')->on('mt_accounts')->onUpdate('cascade')->onDelete('cascade');
            $table->unsignedInteger('mam_account_id');
            $table->foreign('mam_account_id')->references('id')->on('mt_accounts')->onUpdate('cascade')->onDelete('cascade');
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
        Schema::dropIfExists('mt_account_mam_attacheds');
    }
}
