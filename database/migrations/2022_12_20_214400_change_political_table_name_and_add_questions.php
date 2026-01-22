<?php

use App\Models\AffiliateWebsite;
use Illuminate\Support\Facades\Schema;
use App\Models\PoliticallyPersonQuestion;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::rename('politically_person_questions', 'kyc_questionnaire');
        Schema::rename('politically_person_answers', 'kyc_questionnaire_answers');
        Schema::rename('user_politically_person_answers', 'user_kyc_questionnaire_answers');

        Schema::table('kyc_questionnaire_answers', function (Blueprint $table) {
            $table->renameColumn('politically_person_question_id', 'kyc_questionnaire_id');
        });

        Schema::table('user_kyc_questionnaire_answers', function (Blueprint $table) {
            $table->renameColumn('politically_person_question_id', 'kyc_questionnaire_id');
            $table->renameColumn('politically_person_answer_id', 'kyc_questionnaire_answer_id');
        });

        $africa_website_id = AffiliateWebsite::query()->where('iso', 'africa')->value('id');

        $questions = [
            [
                'name' => 'Do you have experience in trading in margin forex and/or CFDs?',
                'key' => 'trading_experience',
                'type' => 'checkbox',
                'affiliate_website_id' => $africa_website_id,
                'is_required' => '1',
                'has_answer' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Do you have prior training on the demo account or gone through educational material on our website to understand complex products?',
                'key' => 'open_demo_account',
                'type' => 'checkbox',
                'affiliate_website_id' => $africa_website_id,
                'is_required' => '0',
                'has_answer' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        PoliticallyPersonQuestion::insert($questions);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
};
