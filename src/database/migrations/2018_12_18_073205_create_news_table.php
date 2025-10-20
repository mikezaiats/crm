<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateNewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('news', function (Blueprint $table) {
            $table->increments('id');
            $table->text('title')->nullable();
            $table->longText('text');
            $table->string('country');
            $table->string('language');
            $table->text('url');
            $table->text('main_image')->nullable();
            $table->timestamp('published');
            $table->timestamps();
        });
        // Full Text Index
        DB::statement('ALTER TABLE news ADD FULLTEXT fulltext_index (title, text)');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('news');
    }
}
