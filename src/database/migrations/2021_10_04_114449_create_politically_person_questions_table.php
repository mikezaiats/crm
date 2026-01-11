<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePoliticallyPersonQuestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('politically_person_questions', function (Blueprint $table) {
            $table->increments('id');
            $table->string('key');
            $table->string('name');
            $table->unsignedInteger('affiliate_website_id');
            $table->foreign('affiliate_website_id')->references('id')->on('affiliate_websites')->onUpdate('cascade')->onDelete('cascade');
            $table->string('type');
            $table->enum('has_answer', ['0', '1']);
            $table->enum('is_required', ['0', '1']);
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
        Schema::dropIfExists('politically_person_questions');
    }
}
