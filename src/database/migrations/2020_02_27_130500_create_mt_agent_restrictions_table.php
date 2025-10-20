<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMtAgentRestrictionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('mt_agent_restrictions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('mt_account_id');
            $table->foreign('mt_account_id')->references('id')->on('mt_accounts')->onUpdate('cascade')->onDelete('cascade');
            $table->json('settings');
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
        Schema::dropIfExists('mt_agent_restrictions');
    }
}
