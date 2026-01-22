<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMtTagsTable extends Migration
{
    public function up()
    {
        Schema::create('mt_tags', function (Blueprint $table) {
            $table->id();
            $table->string('type');
            $table->string('key');
            $table->text('comment');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('mt_tags');
    }
}
