<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class DropJscQuestionAnswersTabels extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('user_politically_exposed_answers');
        Schema::dropIfExists('politically_exposed_answers');
        Schema::dropIfExists('politically_exposed_questions');
        Schema::dropIfExists('user_politically_exposeds');
        Schema::dropIfExists('user_us_citizenship_answers');
        Schema::dropIfExists('us_citizenship_answers');
        Schema::dropIfExists('us_citizenship_questions');
        Schema::dropIfExists('user_us_citizens');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
