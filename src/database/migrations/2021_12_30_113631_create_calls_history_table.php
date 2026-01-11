<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCallsHistoryTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('calls_history', function (Blueprint $table) {
            $table->id();
            $table->string('call_id');
            $table->string('source');
            $table->integer('agent_user_id')->nullable();
            $table->integer('client_user_id')->nullable();
            $table->string('agent_number');
            $table->string('client_number');
            $table->date('start_at');
            $table->date('end_at');
            $table->string('direction');
            $table->integer('duration')->default(0);
            $table->string('status');
            $table->string('record_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('calls_history');
    }
}
