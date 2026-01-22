<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMtGroupCommissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mt_group_commissions', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('mt_group_id');
            $table->foreign('mt_group_id')->references('id')->on('mt_groups')->onUpdate('cascade')->onDelete('cascade');

            $table->string('referral');
            $table->string('close_deal');
            $table->string('follow_deal');
            $table->string('manager')->nullable();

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
        Schema::dropIfExists('mt_group_commissions');
    }
}
