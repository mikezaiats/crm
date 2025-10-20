<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccountFormsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('account_forms', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('account_form_category_id');
            $table->foreign('account_form_category_id')->references('id')->on('account_form_categories');
            $table->string('name');
            $table->string('file');
            $table->json('websites')->nullable();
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
        Schema::dropIfExists('account_forms');
    }
}
