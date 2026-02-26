<?php

namespace App\Traits;

trait HandlesKycStepNavigation
{
    protected array $tabToStrengthKey = [
        'seych-personal-information' => 'profile_information',
        'seych-source-of-income' => 'source_of_income',
        'seych-documents' => 'documents',
        'seych-terms-and-conditions' => 'terms_and_conditions',
        'proof_of_identity' => 'documents',
        'personal_information' => 'profile_information',
        'africa-personal-information' => 'profile_information',
        'africa-employment-information' => 'employment_information',
        'africa-source-of-income' => 'source_of_income',
        'africa-client-eligibility' => 'client_eligibility',
        'africa-documents' => 'documents',
        'africa-terms-and-conditions' => 'terms_and_conditions',
        'documents_corporate_jsc' => 'documents',
        'company_holders_jsc' => 'company_holders',
    ];

    protected function getMissingStrengthForms(): array
    {
        $data = $this->user->application->getAppProfileStrength($this->user->application);

        $missing = [];

        foreach ($data['strength_data'] as $key => $value) {
            if (is_array($value)) {
                foreach ($value as $user_id => $user_value) {
                    if ((int) $user_value < 1) {
                        $missing[$key] = $user_value;

                        break;
                    }
                }
            } else {
                if ((int) $value < 1) {
                    $missing[$key] = $value;
                }
            }
        }

        return $missing;
    }

    protected function resolveCurrentStep(array $missing, array $forms, bool $multiSteps, bool $id_wise_enabled = false): int
    {
        if (!$multiSteps || empty($missing)) {
            return 0;
        }

        if ($id_wise_enabled) {
            $docs = ['upload-options', 'sumsub'];

            foreach ($forms as $key => $form) {
                if (in_array($form, $docs)) {
                    $forms[$key] = 'documents';
                }
            }
        }

        foreach ($forms as $stepIndex => $form) {
            $strengthKey = $this->tabToStrengthKey[$form] ?? $form;

            if (!isset($missing[$strengthKey])) {
                continue;
            }

            if ((int) $missing[$strengthKey] < 1) {
                return $stepIndex;
            }
        }

        return 0;
    }

    protected function getStepsStatus(
        array $forms,
        array $app_strength,
        array $formToStrengthKey = []
    ): array {
        return collect($forms)
            ->map(function ($formKey, $index) use ($app_strength, $formToStrengthKey) {
                $strengthKey = $formToStrengthKey[$formKey] ?? $formKey;

                $strengthData = $app_strength['strength_data'][$strengthKey] ?? null;

                $completed = false;

                if (is_array($strengthData)) {
                    $completed = collect($strengthData)
                        ->contains(fn ($v) => (int) $v === 1);
                } elseif (!is_null($strengthData)) {
                    $completed = (float) $strengthData >= 1;
                } else {
                    $completed = (int) $strengthData === 1;
                }

                return [
                    'key' => $formKey,
                    'completed' => $completed,
                ];
            })
            ->values()
            ->toArray();
    }

    /**
     * Mark the current step as completed in the stepsStatus array.
     */
    protected function markStepCompleted(): void
    {
        if (isset($this->stepsStatus[$this->currentStep])) {
            $this->stepsStatus[$this->currentStep]['completed'] = true;
        }
    }

    /**
     * Get the maximum step index for navigation bounds checking.
     * Supports both numberOfSteps (count) and totalStep (max index) properties.
     */
    protected function getMaxStepIndex(): int
    {
        if (property_exists($this, 'totalStep')) {
            return $this->totalStep;
        }

        if (property_exists($this, 'numberOfSteps')) {
            return $this->numberOfSteps - 1;
        }

        return count($this->forms) - 1;
    }

    /**
     * Fetch data for the given step.
     * Components should implement either fetch() or getData() method.
     */
    protected function fetchStepData(int $step): void
    {
        if (method_exists($this, 'fetch')) {
            $this->fetch($step);
        } elseif (method_exists($this, 'getData')) {
            $this->getData($step);
        }
    }

    public function next(): void
    {
        $this->redirectIfNotAllowed();

        $this->store();

        $maxStep = $this->getMaxStepIndex();

        if ($this->currentStep < $maxStep) {
            $this->currentStep++;
            $this->form = $this->forms[$this->currentStep] ?? $this->form;
            $this->fetchStepData($this->currentStep);
        }
    }

    public function back(): void
    {
        $this->clearTemp();

        if (!empty($documentKeys = $this->getAllFilesInputs())) {
            $this->reset($documentKeys);
        }

        if ($this->currentStep > 0) {
            $this->currentStep--;
            $this->form = $this->forms[$this->currentStep] ?? $this->form;
            $this->fetchStepData($this->currentStep);
        }
    }

    public function goToStep(int $step): void
    {
        $this->redirectIfNotAllowed();

        $maxStep = $this->getMaxStepIndex();

        if ($step < 0 || $step > $maxStep) {
            return;
        }

        // Don't navigate if clicking on current step
        if ($step === $this->currentStep) {
            return;
        }

        // Only save when moving forward
        if ($step > $this->currentStep) {
            $this->store();

            if ($this->multiSteps && property_exists($this, 'pass')) {
                if ($this->form == 'client_eligibility' && !$this->pass) {
                    return;
                }

                if ($this->form == 'target_market_determination' && !$this->pass) {
                    return;
                }

                if ($this->form == 'questionnaire_for_client_risk' && !$this->pass) {
                    return;
                }
            }
        }

        $currentStepStatus = $this->stepsStatus[$this->currentStep] ?? null;

        $nextStepStatus = collect($this->stepsStatus)
            ->slice($this->currentStep + 1)
            ->firstWhere('completed', false);

        if ($currentStepStatus && $nextStepStatus && $currentStepStatus['completed'] && $nextStepStatus['completed'] === false) {
            $step = array_search($nextStepStatus, $this->stepsStatus);
        }

        $this->clearTemp();

        if (!empty($documentKeys = $this->getAllFilesInputs())) {
            $this->reset($documentKeys);
        }

        $this->currentStep = $step;
        $this->form = $this->forms[$this->currentStep] ?? $this->form;
        $this->fetchStepData($this->currentStep);
    }
}
