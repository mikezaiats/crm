<?php

namespace Database\Seeders;

use App\Models\AffiliateWebsite;
use App\Models\AsicAnswer;
use App\Models\AsicQuestion;
use App\Models\SourceOfFundQuestion;
use Illuminate\Database\Seeder;

class CyprusAddNewQuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $question = [
            [
                'question' => 'Can you afford to lose the funds you plan to invest?',
                'type' => AsicQuestion::ABILITY_TO_BEAR_LOSSES,
                'is_numeric' => '0',
                'answers' => [
                    [
                        'question_answer' => 'Yes',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => 'No',
                        'correct' => '0',
                    ],
                ],
            ],
        ];

        foreach ($question as $key => $value) {
            $newQuestion = AsicQuestion::updateOrCreate([
                'question' => $value['question'],
                'type' => $value['type'],
            ], [
                'is_numeric' => $value['is_numeric'],
            ]);

            foreach ($value['answers'] as $k => $v) {
                AsicAnswer::updateOrCreate([
                    'asic_question_id' => $newQuestion->id,
                    'question_answer' => $v['question_answer'],
                ], [
                    'correct' => $v['correct'],
                ]);
            }
        }

        $this->command->info('New question added successfully!');

        $affiliateWebsiteId = AffiliateWebsite::query()->where('iso', 'cyprus')->value('id');

        //update question in source of funds
        $sourceOfFundsQuestion = SourceOfFundQuestion::query()
                    ->where('name', 'Annual income')
                    ->where('affiliate_website_id', $affiliateWebsiteId)
                    ->first();

        if ($sourceOfFundsQuestion) {
            $sourceOfFundsQuestion->update([
                'name' => 'Average Annual Income',
            ]);
        }

        $this->command->info('Question updated successfully!');

        $anticipatedTurnoverQuestion = SourceOfFundQuestion::query()
                    ->where('name', 'Anticipated account turnover')
                    ->where('affiliate_website_id', $affiliateWebsiteId)
                    ->first();

        if ($anticipatedTurnoverQuestion) {
            $anticipatedTurnoverQuestion->update([
                'name' => 'Anticipated account turnover within the next 12 months',
            ]);
        }

        $this->command->info('Question updated successfully!');
    }
}
