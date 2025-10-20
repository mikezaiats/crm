<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmailTagSubTypesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('email_tag_sub_types', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('email_tag_id');
            $table->foreign('email_tag_id')->references('id')->on('email_tags')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedInteger('sub_type_id');
            $table->foreign('sub_type_id')->references('id')->on('order_types')->onDelete('cascade')->onUpdate('cascade');
            $table->text('sub_type_model');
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
        Schema::dropIfExists('email_tag_sub_types');
    }
}
