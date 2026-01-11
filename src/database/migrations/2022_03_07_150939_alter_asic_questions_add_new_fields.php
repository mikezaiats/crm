<?php

use App\Models\AsicQuestion;
use App\Models\UserEligibilityTrial;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterAsicQuestionsAddNewFields extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('asic_questions', function ($table) {
            $table->tinyInteger('type')->after('question')->nullable();
            $table->enum('is_numeric', ['0', '1'])->after('type')->nullable();
        });

        $questions = AsicQuestion::all();

        foreach ($questions as $question) {
            $question->type = AsicQuestion::KYC;
            $question->save();
        }

        Schema::table('user_eligibility_trials', function ($table) {
            $table->tinyInteger('type')->after('count')->nullable();
            $table->enum('pass', ['0', '1'])->after('type')->nullable();
        });

        $trails = UserEligibilityTrial::all();

        foreach ($trails as $trail) {
            $trail->type = UserEligibilityTrial::KYC;
            $trail->save();
        }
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
