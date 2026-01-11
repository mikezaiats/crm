<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrackEmailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('track_emails', function (Blueprint $table) {
            $table->increments('id');
            $table->text('model_name');
            $table->unsignedInteger('model_id');
            $table->unsignedInteger('target_count')->default(0);
            $table->unsignedInteger('open_count')->default(0);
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
        Schema::dropIfExists('track_emails');
    }
}
