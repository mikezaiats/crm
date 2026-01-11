<?php

namespace Database\Seeders;

use App\Models\AffiliateWebsite;
use App\Models\Application;
use App\Models\AppType;
use App\Models\AsicQuestion;
use App\Models\UserEligibility;
use Illuminate\Database\Seeder;

class MigrateAsicQuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $corporateId = AppType::query()->where('name', 'corporate')->value('id');
        $affiliateWebsiteId = AffiliateWebsite::query()->where('iso', 'au')->value('id');

        $applications = Application::query()
                ->where('app_type_id', $corporateId)
                ->where('affiliate_website_id', $affiliateWebsiteId)
                ->whereNull('deleted_at')
                ->whereJsonContains('profile_strength->target_market_determination', 0)
                ->whereJsonContains('profile_strength->questionnaire_for_client_risk', 0)
                ->get();

        if ($applications->isEmpty()) {
            $this->command->info('No corporate applications found for migration.');

            return;
        }

        foreach ($applications as $app) {
            $this->command->info("Processing Application ID: {$app->id}");

            $exists_type_risk = $app->userEligibility()->whereHas('asicQuestion', function ($query) {
                $query->where('type', AsicQuestion::QUESTIONNAIRE_FOR_CLIENT_RISK_CORPORATE);
            })->exists();

            if (!$exists_type_risk) {
                $question = AsicQuestion::query()
                        ->where('type', AsicQuestion::QUESTIONNAIRE_FOR_CLIENT_RISK_CORPORATE)
                        ->get();

                foreach ($question as $q) {
                    UserEligibility::create([
                        'application_id' => $app->id,
                        'asic_question_id' => $q->id,
                        'asic_answer_id' => null,
                        'answer_text' => null
                    ]);
                }
            } else {
                $this->command->warn("Application ID: {$app->id} already has questionnaire for client risk questions.");
            }

            $exists_type_tmd = $app->userEligibility()->whereHas('asicQuestion', function ($query) {
                $query->where('type', AsicQuestion::TARGET_MARKET_DETERMINATION_CORPORATE);
            })->exists();

            if (!$exists_type_tmd) {
                $question = AsicQuestion::query()->where('type', AsicQuestion::TARGET_MARKET_DETERMINATION_CORPORATE)
                    ->inRandomOrder()
                    ->take(10)
                    ->get();

                foreach ($question as $q) {
                    UserEligibility::create([
                        'application_id' => $app->id,
                        'asic_question_id' => $q->id,
                        'asic_answer_id' => null,
                        'answer_text' => null
                    ]);
                }
            } else {
                $this->command->warn("Application ID: {$app->id} already has target market determination questions.");
            }
        }
    }
}
