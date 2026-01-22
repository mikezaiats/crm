<?php

namespace Database\Seeders;

use App\Models\AffiliateWebsite;
use App\Models\SourceOfFundAnswer;
use App\Models\SourceOfFundQuestion;
use Illuminate\Database\Seeder;

class CyprusSourceOfIncomeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cyprus = AffiliateWebsite::query()->where('iso', 'cyprus')->value('id');

        $questions = [
            [
                'name' => 'Profession/Industry',
                'key' => 'profession_industry',
                'affiliate_website_id' => $cyprus,
                'type' => 'dropdown',
                'has_answer' => '1',
                'is_required' => '1',
                'answers' => [
                    'Accountancy',
                    'Admin/Secretarial',
                    'Agriculture',
                    'Catering/Hospitality',
                    'Marketing/PR',
                    'Education',
                    'Engineering',
                    'Financial Services',
                    'Healthcare',
                    'HR',
                    'IT',
                    'Legal',
                    'Manufacturing',
                    'Military',
                    'Property/Construction',
                    'Telecommunications',
                    'Transport Logistics',
                    'Other',
                ]
            ],
            [
                'name' => 'Employment status',
                'key' => 'employment_status',
                'affiliate_website_id' => $cyprus,
                'type' => 'radio',
                'has_answer' => '1',
                'is_required' => '1',
                'answers' => [
                    'Employed (full-time) Private Company' => 'Please enter the name of your Employer',
                    'Employed (part-time)' => 'Please enter the name of your Employer',
                    'Self Employed',
                    'Unemployed',
                    'Retired',
                    'Student',
                    'Employed (full-time) Public Company' => 'Please enter the name of your Employer',
                    'Homeworker',
                    'Temporary/Contract Worker'
                ]
            ],
            [
                'name' => 'Average Annual Income',
                'key' => 'annual_income',
                'affiliate_website_id' => $cyprus,
                'type' => 'radio',
                'has_answer' => '1',
                'is_required' => '1',
                'answers' => [
                    '€750.000+' => 'Please Specify',
                    '€375.000-€750.000',
                    '€150.000-€375.000',
                    '€75.000-€150000',
                    '€30.000-€75.000',
                    '€15.000-€30.000',
                    '€0-€15.000',
                ]
            ],
            [
                'name' => 'Total wealth',
                'key' => 'total_wealth',
                'affiliate_website_id' => $cyprus,
                'type' => 'radio',
                'has_answer' => '1',
                'is_required' => '1',
                'answers' => [
                    '€750.000+' => 'Please Specify',
                    '€375.000-€750.000',
                    '€150.000-€375.000',
                    '€50.000-€150.000',
                    '€20.000-€50.000',
                    '€15.000-€30.000',
                    '€5.000-€20.000',
                    '€0-€5.000',
                ]
            ],
            [
                'name' => 'Source of income & wealth',
                'key' => 'source_of_income_wealth',
                'affiliate_website_id' => $cyprus,
                'type' => 'checkbox',
                'has_answer' => '1',
                'is_required' => '1',
                'answers' => [
                    'Income or Savings from Employment/Business',
                    'Employment/Business Proceeds',
                    'Rent',
                    'Borrowed Funds/Loan',
                    'Pension of Government benefits',
                    'Inheritance',
                    'Investment income',
                    'Property Sale',
                    'Business Sale',
                    'Other'
                ]
            ],
            [
                'name' => 'Transaction Frequency',
                'key' => 'transaction_frequency',
                'affiliate_website_id' => $cyprus,
                'type' => 'radio',
                'has_answer' => '1',
                'is_required' => '1',
                'answers' => [
                    'Daily',
                    'Weekly',
                    'Monthly'
                ]
            ],
            [
                'name' => 'Anticipated Account Turnover Within the Next 12 Months',
                'key' => 'anticipated_account_turnover',
                'affiliate_website_id' => $cyprus,
                'type' => 'radio',
                'has_answer' => '1',
                'is_required' => '1',
                'answers' => [
                    '€750.000+' => 'Please Specify',
                    '€375.000-€750.000',
                    '€150.000-€375.000',
                    '€50.000-€150.000',
                    '€20.000-€50.000',
                    '€5.000-€20.000',
                    '€0-€5.000'
                ]
            ],
        ];

        SourceOfFundAnswer::query()->whereHas('sourceOfFundQuestion', function ($query) use ($cyprus) {
            $query->where('affiliate_website_id', $cyprus);
        })->delete();

        SourceOfFundQuestion::query()->where('affiliate_website_id', $cyprus)->delete();

        foreach ($questions as $question) {
            $source_of_fund_question = SourceOfFundQuestion::query()->create([
                'name' => $question['name'],
                'key' => $question['key'],
                'affiliate_website_id' => $question['affiliate_website_id'],
                'type' => $question['type'],
                'has_answer' => $question['has_answer'],
                'is_required' => $question['is_required'],
            ]);

            foreach ($question['answers'] as $key => $answer) {
                if (is_string($key)) {
                    SourceOfFundAnswer::query()->create([
                        'name' => $key,
                        'placeholder' => $answer,
                        'is_text' => 1,
                        'source_of_fund_question_id' => $source_of_fund_question->id,
                    ]);
                } else {
                    SourceOfFundAnswer::query()->create([
                        'name' => $answer,
                        'is_text' => 0,
                        'source_of_fund_question_id' => $source_of_fund_question->id,
                    ]);
                }
            }

            $this->command->info("Seeded question: {$source_of_fund_question->id} for Cyprus website.");
        }
    }
}
