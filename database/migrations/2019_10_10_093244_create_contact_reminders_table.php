<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContactRemindersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contact_reminders', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_application_id')->nullable();
            $table->foreign('user_application_id')->references('id')->on('applications')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedInteger('admin_application_id')->nullable();
            $table->foreign('admin_application_id')->references('id')->on('applications')->onDelete('cascade')->onUpdate('cascade');
            $table->timestamp('contact_time');
            $table->text('notes')->nullable();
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
        Schema::dropIfExists('contact_reminders');
    }
}
