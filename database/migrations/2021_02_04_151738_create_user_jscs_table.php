<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserJscsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_jscs', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $table->string('title')->nullable();
            $table->string('english_name')->nullable();
            $table->string('arabic_name')->nullable();
            $table->string('id_number')->nullable();
            $table->string('place_of_birth')->nullable();
            $table->string('job_title')->nullable();
            $table->enum('politically_person', ['0', '1'])->default(0)->nullable();
            $table->enum('us_citizen', ['0', '1'])->default(0)->nullable();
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
        Schema::dropIfExists('user_jscs');
    }
}
