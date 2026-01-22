<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGroupTagCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('group_tag_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('group_tag_id');
            $table->foreign('group_tag_id')->references('id')->on('group_tags')->cascadeOnDelete()->cascadeOnUpdate();
            $table->unsignedInteger('group_id');
            $table->foreign('group_id')->references('id')->on('mt_groups')->cascadeOnDelete()->cascadeOnUpdate();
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
        Schema::dropIfExists('group_tag_categories');
    }
}
