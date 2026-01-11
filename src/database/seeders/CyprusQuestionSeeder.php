<?php

namespace Database\Seeders;

use App\Models\AsicAnswer;
use App\Models\AsicQuestion;
use Illuminate\Database\Seeder;

class CyprusQuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $questions = [
            // Trading Experience Questions
            [
                'question' => 'Do you have any trading experience in Contracts for Difference (CFDs)?',
                'type' => AsicQuestion::TRADING_EXPERIENCE,
                'is_numeric' => '0',
                'answers' => [
                    [
                        'question_answer' => 'Yes, I have less than 1 year of trading experience',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => 'Yes, I have 1+ years of trading experience',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => 'Yes, I have 2+ years of trading experience',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => 'Yes, I have 4+ years of trading experience',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => 'No, I have no trading experience',
                        'correct' => '1',
                    ],
                ],
            ],
            [
                'question' => 'What is your average monthly amount invested in Contracts for Difference (CFDs)?',
                'type' => AsicQuestion::TRADING_EXPERIENCE,
                'is_numeric' => '0',
                'answers' => [
                    [
                        'question_answer' => 'None',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => '€0-€500',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => '€500-€2500',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => '€2500-€10000',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => '€10000+',
                        'correct' => '1',
                    ],
                ],
            ],
            [
                'question' => 'What was the average level of leverage you used for trading in Exchange Traded Derivatives and/or OTC Derivatives?',
                'type' => AsicQuestion::TRADING_EXPERIENCE,
                'is_numeric' => '0',
                'answers' => [
                    [
                        'question_answer' => 'No leverage used (1:1)',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => 'Up to 1:10',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => 'Between 1:10-1:25',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => 'Between 1:25-1:100',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => 'More than 1:100',
                        'correct' => '1',
                    ],
                ],
            ],
            [
                'question' => 'Are there any other Financial Instruments which you are familiar with and/or you have prior Trading Experience?',
                'type' => AsicQuestion::TRADING_EXPERIENCE,
                'is_numeric' => '1',
                'answers' => [
                    [
                        'question_answer' => 'Yes',
                        'correct' => '1',
                        'is_text' => '1',
                    ],
                    [
                        'question_answer' => 'No',
                        'correct' => '1',
                    ],
                ],
            ],
            //Investment Knowledge Questions
            [
                'question' => 'The required margin to open a position of 100 000 (1 lot) EUR/USD if your leverage is 1:100, will be',
                'type' => AsicQuestion::INVESTMENT_KNOWLEDGE,
                'is_numeric' => '0',
                'answers' => [
                    [
                        'question_answer' => '100.000 EUR',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => '1.000 EUR',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => '2.000 EUR',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => 'I do not know',
                        'correct' => '0',
                    ],
                ],
            ],
            [
                'question' => 'If the Facebook share that is traded through Nasdaq drops significantly, the price of Facebook CFD you bought will?',
                'type' => AsicQuestion::INVESTMENT_KNOWLEDGE,
                'is_numeric' => '0',
                'answers' => [
                    [
                        'question_answer' => 'Move in the same direction,',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => 'Move in the opposite direction',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => 'Will not be affected',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => 'I do not know',
                        'correct' => '0',
                    ],
                ],
            ],
            [
                'question' => 'When will a deal close automatically?',
                'type' => AsicQuestion::INVESTMENT_KNOWLEDGE,
                'is_numeric' => '0',
                'answers' => [
                    [
                        'question_answer' => 'Equity reached Maintenance Margin',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => 'Market reached Stop Loss or Take Profit',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => 'Both options are correct',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => 'I do not know',
                        'correct' => '0',
                    ],
                ],
            ],
            // Ability to Bear Losses Questions
            [
                'question' => 'Reason for opening the account?',
                'type' => AsicQuestion::ABILITY_TO_BEAR_LOSSES,
                'is_numeric' => '0',
                'answers' => [
                    [
                        'question_answer' => 'Hedging',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => 'Speculation',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => 'Capital Preservation',
                        'correct' => '1',
                    ],
                ],
            ],
            [
                'question' => 'When investing in CFDs what do you consider as an acceptable risk reward profile for your investments (i.e. possible losses and possible gains)?',
                'type' => AsicQuestion::ABILITY_TO_BEAR_LOSSES,
                'is_numeric' => '0',
                'answers' => [
                    [
                        'question_answer' => 'Preservation of capital/Secure investment: low exposure to risk',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => 'Medium term growth: moderate exposure to risk',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => 'Speculation: high exposure to risk',
                        'correct' => '1',
                    ],
                ],
            ],
            [
                'question' => 'Please state your average yearly net disposable income (i.e. total income minus expenses e.g. living expenses, mortgage/rent payments, debt instalments, credit card payments etc..)',
                'type' => AsicQuestion::ABILITY_TO_BEAR_LOSSES,
                'is_numeric' => '0',
                'answers' => [
                    [
                        'question_answer' => 'Up to €2.000',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => '€2.000-€10.000',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => '€10.000-€25.000',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => 'Over €25.000',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => 'No Disposable Income',
                        'correct' => '0',
                    ],
                ]
            ],
            [
                'question' => 'Contracts for Difference (CFDs) are high risk speculative products and can result in the loss of your entire investment amount.',
                'type' => AsicQuestion::ABILITY_TO_BEAR_LOSSES,
                'is_numeric' => '0',
                'answers' => [
                    [
                        'question_answer' => 'I am willing and capable to suffer losses',
                        'correct' => '1',
                    ],
                    [
                        'question_answer' => 'I am NOT willing or capable to lose money',
                        'correct' => '0',
                    ]
                ],
            ],
        ];

        AsicAnswer::query()->whereIn('asic_question_id', function ($query) {
            $query->select('id')->from('asic_questions')->whereIn('type', [
                AsicQuestion::TRADING_EXPERIENCE,
                AsicQuestion::INVESTMENT_KNOWLEDGE,
                AsicQuestion::ABILITY_TO_BEAR_LOSSES,
            ]);
        })->delete();

        AsicQuestion::query()->whereIn('type', [
            AsicQuestion::TRADING_EXPERIENCE,
            AsicQuestion::INVESTMENT_KNOWLEDGE,
            AsicQuestion::ABILITY_TO_BEAR_LOSSES,
        ])->delete();

        foreach ($questions as $question) {
            AsicQuestion::withoutEvents(function () use ($question) {
                $created_question = AsicQuestion::query()->updateOrCreate([
                    'question' => $question['question'],
                    'type' => $question['type'],
                ], [
                    'is_numeric' => $question['is_numeric'],
                ]);

                foreach ($question['answers'] as $answer) {
                    AsicAnswer::query()->updateOrCreate([
                        'question_answer' => $answer['question_answer'],
                        'asic_question_id' => $created_question->id,
                    ], [
                        'correct' => $answer['correct'],
                        'is_text' => $answer['is_text'] ?? '0',
                    ]);
                }

                $this->command->info("Question {$created_question->id} added successfully.");
            });
        }
    }
}
