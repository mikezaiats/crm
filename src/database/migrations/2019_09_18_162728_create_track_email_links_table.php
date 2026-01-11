<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTrackEmailLinksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('track_email_links', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('track_email_id');
            $table->foreign('track_email_id')->references('id')->on('track_emails')->onDelete('cascade')->onUpdate('cascade');
            $table->text('link');
            $table->unsignedInteger('click_count')->default(0);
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
        Schema::dropIfExists('track_email_links');
    }
}
