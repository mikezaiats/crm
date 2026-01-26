<?php

namespace App\Traits;

use App\Models\Application;
use App\Models\AsicQuestion;
use App\Models\QuestionDependency;
use App\Models\UserEligibilityTrial;
use Carbon\Carbon;

trait HandlesEligibilityQuestions
{
    private function loadQuestionsWithFallback(array $fallbackConfigs, &$trialType = null)
    {
        foreach ($fallbackConfigs as $config) {
            $query = $this->user->application->userEligibility();
            
            if (!empty($config['types'])) {
                $query->whereHas('asicQuestion', function ($q) use ($config) {
                    $q->where(function ($subQ) use ($config) {
                        foreach ($config['types'] as $type) {
                            $subQ->orWhere('type', $type);
                        }
                    });
                })->with(['asicQuestion' => function ($q) use ($config) {
                    $q->where(function ($subQ) use ($config) {
                        foreach ($config['types'] as $type) {
                            $subQ->orWhere('type', $type);
                        }
                    })->with(['asicAnswer' => function ($subQuery) {
                        $subQuery->orderBy('sort_order');
                    }]);
                }]);
            } else {
                $query->with(['asicQuestion.asicAnswer' => function ($subQuery) {
                    $subQuery->orderBy('sort_order');
                }]);
            }

            $query->withAggregate('asicQuestion', 'sort_order')
                  ->orderBy('asic_question_sort_order');

            if (isset($config['limit'])) {
                $query->take($config['limit']);
            }

            $results = $query->get();

            if ($results->count() > 0) {
                if (isset($config['trialType'])) {
                    $trialType = $config['trialType'];
                }
                return $results;
            }
        }

        return collect();
    }

    /**
     * Handle user trial creation and validation
     *
     * @param string $trialType Type of trial to create/check
     * @return void
     */
    private function handleUserTrials($trialType)
    {
        $this->user_trial = UserEligibilityTrial::query()
            ->firstOrCreate([
                'application_id' => $this->user->application_id,
                'type' => $trialType,
            ], [
                'count' => 0,
            ]);

        if ($this->user_trial?->count >= 3 && $this->multiSteps) {
            $this->pass = false;
            $this->errorMessage = true;
        } else {
            $updatedAt = Carbon::parse($this->user_trial?->updated_at)
                ->addDay()
                ->setTimezone(config('app.timezone'));
            
            // User can take test if: count < 2 OR (count == 2 AND 24h has passed)
            $this->today_trials = ($this->user_trial?->count < 2) || 
                                  ($this->user_trial?->count == 2 && now() > $updatedAt);
        }
    }

    /**
     * Build eligibility data array from questions with translations
     *
     * @param \Illuminate\Support\Collection $questions Questions collection
     * @param array|null $textAnswers Reference to array for storing text answer IDs
     * @param array|null $textAnswersMap Reference to array for storing text answer values
     * @return array
     */
    private function buildEligibilityData($questions, &$textAnswers = null, &$textAnswersMap = null)
    {
        $eligibilityData = [];

        foreach ($questions as $question) {
            if (!blank($question->answer_text) && $textAnswers !== null) {
                $textAnswers[] = $question->asic_answer_id;
                $textAnswersMap[$question->asic_question_id] = $question->answer_text;
            }

            foreach ($question->getTranslatedAsicQuestion(session('locale')) as $translated_question) {
                $translated_answers = $translated_question->getTranslatedAsicAnswer(session('locale'));
                
                if ($translated_answers->isEmpty()) {
                    continue;
                }

                $eligibilityData[$question->asic_question_id] = [
                    'question' => $translated_question->question,
                    'note' => $translated_question->note,
                    'sort_order' => $translated_question->sort_order ?? $question->asic_question_sort_order ?? 0,
                    'answer' => []
                ];

                foreach ($translated_answers as $answer) {
                    $answerData = [
                        'question_answer' => $answer->question_answer,
                        'correct' => $answer->correct,
                        'sort_order' => $answer->sort_order ?? 0,
                    ];

                    if (isset($answer->is_text)) {
                        $answerData['is_text'] = $answer->is_text;
                    }

                    $eligibilityData[$question->asic_question_id]['answer'][$answer->id] = $answerData;
                }
            }
        }

        return $eligibilityData;
    }

    /**
     * Load client eligibility questions and data
     *
     * @return void
     */
    protected function loadClientEligibility()
    {
        $this->passed_user_eligibility = $this->app_strength['strength_data']['client_eligibility'] ?? [];

        // Load eligibility questions with version fallback (V3 -> V2 -> V1)
        $trialType = null;
        $this->eligibility_question = $this->loadQuestionsWithFallback([
            [
                'types' => [AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST, AsicQuestion::ELIGIBILITY_ASSESSMENT_CALC_TEST],
                'trialType' => UserEligibilityTrial::ELIGIBILITY_ASSESSMENT_TEST
            ],
            [
                'types' => [AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST_OLD, AsicQuestion::ELIGIBILITY_ASSESSMENT_CALC_TEST_OLD],
                'trialType' => UserEligibilityTrial::ELIGIBILITY_ASSESSMENT_TEST
            ],
            [
                'types' => [AsicQuestion::KYC],
                'trialType' => UserEligibilityTrial::KYC
            ]
        ], $trialType);

        $this->handleUserTrials($trialType);
 
        $this->user_eligibility_answers = $this->eligibility_question
            ->whereNotNull('asic_answer_id')
            ->pluck('asic_answer_id', 'asic_question_id')
            ->toArray();

        $this->user_eligibility = $this->buildEligibilityData(
            $this->eligibility_question, 
            $this->shouldBeTextAnswers, 
            $this->user_eligibility_text_answers
        );
    }

    /**
     * Load target market determination questions and data
     *
     * @return void
     */
    protected function loadTargetMarketDetermination()
    {
        $this->passed_user_eligibility_new = $this->app_strength['strength_data']['target_market_determination'];

        $this->target_market_determination_question = $this->loadQuestionsWithFallback([
            ['types' => [AsicQuestion::TARGET_MARKET_DETERMINATION]],
            ['types' => [AsicQuestion::TARGET_MARKET_DETERMINATION_OLD], 'limit' => 10]
        ]);

        $this->tmd_answers = $this->target_market_determination_question
            ->whereNotNull('asic_answer_id')
            ->pluck('asic_answer_id', 'asic_question_id')
            ->toArray();

        $this->user_eligibility_new = $this->buildEligibilityData($this->target_market_determination_question);
    }

    /**
     * Load questionnaire for client risk questions and data
     *
     * @return void
     */
    protected function loadQuestionnaireForClientRisk()
    {
        $this->passed_user_eligibility_risk = $this->app_strength['strength_data']['questionnaire_for_client_risk'];

        $this->questionnaire_for_client_risk = $this->loadQuestionsWithFallback([
            ['types' => [AsicQuestion::QUESTIONNAIRE_FOR_CLIENT_RISK]],
            ['types' => null]
        ]);

        $this->risk_answers = $this->questionnaire_for_client_risk
            ->whereNotNull('asic_answer_id')
            ->pluck('asic_answer_id', 'asic_question_id')
            ->toArray();

        $this->user_eligibility_risk = $this->buildEligibilityData(
            $this->questionnaire_for_client_risk,
            $this->shouldBeTextAnswersRisk,
            $this->risk_text_answers
        );
    }

    private function handleClientEligibility($user)
    {
        $eligibility = $this->eligibility_question->first();

        if (!$eligibility) {
            return;
        }

        $questionType = $eligibility->asicQuestion->type;
        
        if ($questionType == AsicQuestion::ELIGIBILITY_ASSESSMENT_CALC_TEST) {
            $questionType = AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST;
        }

        if ($questionType == AsicQuestion::ELIGIBILITY_ASSESSMENT_CALC_TEST_OLD) {
            $questionType = AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST_OLD;
        }

        $typeConfig = [
            AsicQuestion::KYC => [
                'required_correct' => ceil(count($this->eligibility_question) / 2),
                'random_take' => 5,
            ],
            AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST_OLD => [
                'required_correct' => 4,
                'random_take' => 6,
            ],
            AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST => [
                'required_correct' => 8,
                'random_take' => 10,
                'include_calc' => true,
            ],
        ];

        $config = $typeConfig[$questionType] ?? null;
        
        if (!$config) {
            return;
        }

        $questions_answers = $this->buildQuestionsAnswersMap($this->eligibility_question);
        $correct_answers_count = $this->countCorrectAnswers($this->user_eligibility_answers, $questions_answers);

        if ($this->user_eligibility_answers && $correct_answers_count < $config['required_correct']) {
            $this->handleFailedEligibility($user, $questionType, $config);
        } else {
            $this->handlePassedEligibility($user, $questionType);
        }
    }

    /**
     * Handle target market determination form submission
     */
    private function handleTargetMarketDetermination($user)
    {
        $questions_answers = $this->buildQuestionsAnswersMap($this->target_market_determination_question);
        $correct_answers_count = $this->countCorrectAnswers($this->tmd_answers, $questions_answers);

        // Check dependencies
        $dependencies = QuestionDependency::query()
            ->whereIn('question_id', array_keys($this->tmd_answers))
            ->whereIn('answer_id', array_values($this->tmd_answers))
            ->get();

        if ($dependencies->isNotEmpty()) {
            foreach ($dependencies as $dependency) {
                $first_question = $dependency->dependent_question_id;
                $second_question = $dependency->dependent_question_id_second;

                if ($first_question && !$second_question) {
                    if (isset($this->tmd_answers[$first_question])
                        && $this->tmd_answers[$first_question] == $dependency->dependent_answer_id) {
                        $correct_answers_count--;
                    }
                }

                if ($first_question && $second_question) {
                    if (isset($this->tmd_answers[$first_question])
                        && $this->tmd_answers[$first_question] == $dependency->dependent_answer_id
                        && isset($this->tmd_answers[$second_question])
                        && $this->tmd_answers[$second_question] == $dependency->dependent_answer_id_second) {
                        $correct_answers_count--;
                    }
                }
            }
        }

        if ($correct_answers_count != count($this->target_market_determination_question) && $this->multiSteps) {
            $this->saveAnswers($this->target_market_determination_question, $this->tmd_answers);

            if ($this->is_user) {
                $this->user->application->update([
                    'approved'  => '-1',
                    'completed' => '0',
                ]);
                $comment = trans('content.reason_failed_target_market_determination');
                $this->createOrder($comment);
            }

            $this->pass = false;
            $this->errorMessage = true;

            return redirect()->back()->with('error', __('messages.based_on_your_selection_tmd'));
        } else {
            $this->saveAnswers($this->target_market_determination_question, $this->tmd_answers);

            $hasDataTmd = $user->application
                ->userEligibility()
                ->whereHas('asicQuestion', function ($q) {
                    $q->where('type', AsicQuestion::TARGET_MARKET_DETERMINATION)
                    ->orWhere('type', AsicQuestion::TARGET_MARKET_DETERMINATION_OLD);
                })
                ->where(function ($q) {
                    $q->whereNotNull('asic_answer_id')->orWhereNotNull('answer_text');
                })
                ->exists();

            if ($hasDataTmd) {
                $this->markStepCompleted();
                Application::updateApplicationStrength('target_market_determination', $this->user);
            }

            $this->pass = true;
        }
    }

    /**
     * Handle questionnaire for client risk form submission
     */
    private function handleQuestionnaireForClientRisk($user)
    {
        $this->saveAnswers(
            $this->questionnaire_for_client_risk, 
            $this->risk_answers,
            $this->risk_text_answers
        );

        $hasDataRisk = $user->application
            ->userEligibility()
            ->whereHas('asicQuestion', function ($q) {
                $q->where('type', AsicQuestion::QUESTIONNAIRE_FOR_CLIENT_RISK);
            })
            ->where(function ($q) {
                $q->whereNotNull('asic_answer_id')->orWhereNotNull('answer_text');
            })
            ->exists();

        if ($hasDataRisk) {
            $this->markStepCompleted();
            Application::updateApplicationStrength('questionnaire_for_client_risk', $this->user);
        }

        $this->pass = true;
    }

    /**
     * Build questions-answers mapping for correct answer checking
     */
    private function buildQuestionsAnswersMap($questions)
    {
        $map = [];
        foreach ($questions as $eligibility) {
            foreach ($eligibility->asicQuestion->asicAnswer as $item) {
                $map[$eligibility->asicQuestion->id][$item->id] = $item->correct;
            }
        }
        return $map;
    }

    /**
     * Count correct answers
     */
    private function countCorrectAnswers($userAnswers, $questionsAnswers)
    {
        $count = 0;
        foreach ($userAnswers as $question_id => $answer_id) {
            if (data_get($questionsAnswers, $question_id . '.' . $answer_id) == 1) {
                $count++;
            }
        }
        return $count;
    }

    /**
     * Handle failed eligibility test
     */
    private function handleFailedEligibility($user, $questionType, $config)
    {
        if ($this->is_user && $this->user_trial) {
            $this->user_trial->increment('count');
            $this->user_trial->touch(); // Update timestamp for 24h cooldown
        }

        // Generate random questions
        $random_questions = $this->generateRandomQuestions($questionType, $config);

        // Update eligibility questions with new random questions
        $i = 0;
        foreach ($this->eligibility_question as &$eligibility) {
            $eligibility->asic_answer_id = null;
            $eligibility->asic_question_id = $random_questions[$i++];
            $eligibility->save();
        }

        // Handle trial limits - show message when 24h cooldown is active
        if ($questionType == AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST && $this->is_user && $this->user_trial?->count >= 3) {
            $this->user->application->update([
                'approved'  => '-1',
                'completed' => '0',
            ]);
            $comment = trans('content.reason_client_failed_eligibility');
            $this->createOrder($comment);

            $this->pass = false;
            $this->errorMessage = true;
        } elseif ($this->user_trial?->count >= 3 && $this->multiSteps) {
            $this->pass = false;
            $this->errorMessage = true;
        } elseif ($this->user_trial?->count == 2 && $this->multiSteps) {
            // After 2nd failed attempt, show cooldown message
            $this->pass = false;
            $this->errorMessage = true;
        }

        // Update trials availability
        $this->updateTrialsAvailability();

        // Rebuild eligibility data
        $this->rebuildEligibilityData();

        // Update application strength
        $strengthKey = $this->getStrengthKey($questionType);
        if ($this->hasExistingData($user, $questionType)) {
            Application::updateApplicationStrength($strengthKey, $this->user, '0');
        }

        Application::query()->where('id', $this->user->application_id)->update(['completed' => '0']);

        $this->pass = false;
    }

    /**
     * Handle passed eligibility test
     */
    private function handlePassedEligibility($user, $questionType)
    {
        $this->saveAnswers($this->eligibility_question, $this->user_eligibility_answers, $this->user_eligibility_text_answers);

        // For ELIGIBILITY_ASSESSMENT_TEST, mark first attempt if applicable
        if ($questionType == AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST && $this->is_user && $this->user_trial) {
            $this->user_trial->count = UserEligibilityTrial::FIRST_ATTEMPT;
            $this->user_trial->save();
        }

        $strengthKey = $this->getStrengthKey($questionType);
        if ($this->hasExistingData($user, $questionType)) {
            $this->markStepCompleted();
            Application::updateApplicationStrength($strengthKey, $this->user);
        }

        $this->pass = true;
    }

    /**
     * Generate random questions for retry
     */
    private function generateRandomQuestions($questionType, $config)
    {
        $query = AsicQuestion::query()->where('type', $questionType)->inRandomOrder();

        if ($questionType == AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST) {
            // Exclude already used questions and combine with calc questions
            return $query
                ->whereNotIn('id', $this->eligibility_question->pluck('asic_question_id')->toArray())
                ->take(8)
                ->select('id')
                ->union(
                    AsicQuestion::query()
                        ->where('type', AsicQuestion::ELIGIBILITY_ASSESSMENT_CALC_TEST)
                        ->inRandomOrder()
                        ->take(2)
                        ->select('id')
                )
                ->inRandomOrder()
                ->pluck('id')
                ->toArray();
        }

        return $query->take($config['random_take'])->pluck('id')->toArray();
    }

    /**
     * Update trials availability based on count and time
     */
    private function updateTrialsAvailability()
    {
        if (!$this->user_trial) {
            $this->today_trials = true;
            return;
        }

        $updatedAt = Carbon::parse($this->user_trial->updated_at)
            ->addDay()
            ->setTimezone(config('app.timezone'));

        // User can take test if: count < 2 OR (count == 2 AND 24h has passed)
        $this->today_trials = ($this->user_trial->count < 2) || 
                              ($this->user_trial->count == 2 && now() > $updatedAt);
    }

    /**
     * Rebuild eligibility data after failed attempt
     */
    private function rebuildEligibilityData()
    {
        $this->user_eligibility = [];
        $this->user_eligibility_answers = [];

        foreach ($this->eligibility_question as $question) {
            foreach ($question->getTranslatedAsicQuestion(session('locale')) as $translated_question) {
                $this->user_eligibility[$question->asic_question_id]['question'] = $translated_question->question;
                foreach ($translated_question->getTranslatedAsicAnswer(session('locale')) as $answer) {
                    $this->user_eligibility[$question->asic_question_id]['answer'][$answer->id] = [
                        'question_answer' => $answer->question_answer,
                        'correct' => $answer->correct,
                        'sort_order' => $answer->sort_order ?? 0,
                        'is_text' => $answer->is_text,
                    ];
                }
            }
        }
    }

    /**
     * Save answers to database
     */
    private function saveAnswers($questions, $answers, $textAnswers = [])
    {
        foreach ($questions as &$question) {
            if (isset($answers[$question->asic_question_id])) {
                $question->asic_answer_id = $answers[$question->asic_question_id];
                $question->answer_text = $textAnswers[$question->asic_question_id] ?? null;
                $question->save();
            }
        }
    }

    /**
     * Check if existing data exists for question type
     */
    private function hasExistingData($user, $questionType)
    {
        return $user->application
            ->userEligibility()
            ->whereHas('asicQuestion', function ($q) use ($questionType) {
                $q->where('type', $questionType);
            })
            ->where(function ($q) {
                $q->whereNotNull('asic_answer_id')->orWhereNotNull('answer_text');
            })
            ->exists();
    }

    /**
     * Get strength key based on question type
     */
    private function getStrengthKey($questionType)
    {
        return match($questionType) {
            AsicQuestion::KYC => 'client_eligibility',
            AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST_OLD => 'client_eligibility',
            AsicQuestion::ELIGIBILITY_ASSESSMENT_TEST => 'client_eligibility',
            default => 'client_eligibility',
        };
    }
}