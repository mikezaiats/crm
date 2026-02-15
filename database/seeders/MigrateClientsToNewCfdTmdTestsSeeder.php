<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\AppType;
use App\Models\AsicQuestion;
use App\Models\Country;
use App\Models\DisabledApplication;
use App\Models\UserEligibility;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class MigrateClientsToNewCfdTmdTestsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function () {
            $countryIdAustralia = Country::query()->where('name', 'Australia')->value('id');

            if (!$countryIdAustralia) {
                $this->command->error('Country "Australia" not found. Please ensure it exists in the countries table.');

                return;
            }

            $applications = Application::query()
                ->where('id', '!=', 24586)
                ->where('completed', Application::NOT_COMPLETED)
                ->whereNull('deleted_at')
                ->whereHas('mainUser', function ($query) use ($countryIdAustralia) {
                    $query->where('country_id', '!=', $countryIdAustralia);
                })
                ->whereHas('appType', function ($q) {
                    $q->whereIn('name', [AppType::INDIVIDUAL, AppType::CORPORATE]);
                })
                ->whereHas('affiliateWebsite', function ($q) {
                    $q->where('iso', 'au');
                })
                ->get();

            if ($applications->isEmpty()) {
                $this->command->info('No individual applications found for migration.');

                return;
            }

            foreach ($applications as $app) {
                DisabledApplication::updateOrCreate(
                    [
                        'application_id' => $app->id
                    ],
                    [
                        'comment' => 'This was done based on ticket number INGOT-7084..',
                    ]
                );

                $this->command->info("Disabled Application ID: {$app->id}");
            }

            $applicationsStepTwo = Application::query()
                ->with(['mainUser', 'affiliateWebsite', 'appType'])
                ->whereNull('deleted_at')
                ->whereHas('affiliateWebsite', function ($q) {
                    $q->where('iso', 'au');
                })
                ->whereHas('appType', function ($q) {
                    $q->whereIn('name', [AppType::INDIVIDUAL, AppType::CORPORATE]);
                })
                ->whereNotIn('id', $applications->pluck('id')->push(24586))
                ->doesntHave('disabledApplication')
                ->get();

            if ($applicationsStepTwo->isEmpty()) {
                $this->command->info('No applications found for the second step of migration.');

                return;
            }

            foreach ($applicationsStepTwo as $app) {
                $app->completed = Application::NOT_COMPLETED;
                $app->approved = Application::NOT_APPROVED;
                $profileStrength = json_decode($app->profile_strength, true);
                $profileStrength['client_eligibility'] = 0;
                $profileStrength['target_market_determination'] = 0;
                $app->profile_strength = json_encode($profileStrength);
                $app->save();

                $app->userEligibility()->whereHas('asicQuestion', function ($q) {
                    $q->whereNotIn('type', [
                        AsicQuestion::QUESTIONNAIRE_FOR_CLIENT_RISK,
                        AsicQuestion::QUESTIONNAIRE_FOR_CLIENT_RISK_CORPORATE,
                    ]);
                })->delete();

                $app->userEligibilityTrial()->delete();

                $this->migrateAsicQuestion($app);

                $this->command->info("Migrated Application ID: {$app->id}");
            }
        });
    }

    private function migrateAsicQuestion($application)
    {
        $profileStrength = json_decode($application->profile_strength, true);
        $appType = $application->appType?->name;

        if (array_key_exists('client_eligibility', $profileStrength)) {
            $q_type_1 = AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST;
            $q_type_2 = AsicQuestion::ELIGIBILITY_ASSESSMENT_CALC_TEST;

            $q_count = 8;

            $userQuestions = AsicQuestion::query()
                ->where('type', $q_type_1)
                ->inRandomOrder()
                ->take($q_count)
                ->select('id')
                ->union(
                    AsicQuestion::query()->where('type', $q_type_2)->inRandomOrder()->take(2)->select('id')
                )
                ->inRandomOrder()
                ->pluck('id')
                ->toArray();

            $questionRows = [];
            foreach ($userQuestions as $userQuestion) {
                $question = [
                    'application_id' => $application->id,
                    'asic_question_id' => $userQuestion,
                    'created_at' => date('Y-m-d H:i:s'),
                ];
                $questionRows[] = $question;
            }

            UserEligibility::insert($questionRows);
        }

        if (array_key_exists('target_market_determination', $profileStrength)) {
            $questionType = $appType === 'corporate'
                        ? AsicQuestion::TARGET_MARKET_DETERMINATION_CORPORATE
                        : AsicQuestion::TARGET_MARKET_DETERMINATION;

            $q_count = $appType === 'corporate' ? 10 : 15;

            $userQuestions = AsicQuestion::query()
                                ->where('type', $questionType)
                                ->inRandomOrder()
                                ->take($q_count)
                                ->pluck('id')
                                ->toArray();

            $questionRows = [];
            foreach ($userQuestions as $userQuestion) {
                $question = [
                    'application_id' => $application->id,
                    'asic_question_id' => $userQuestion,
                    'created_at' => date('Y-m-d H:i:s'),
                ];
                $questionRows[] = $question;
            }
            UserEligibility::insert($questionRows);
        }
    }
}
