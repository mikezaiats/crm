<?php

namespace App\Integrations\IDWise\DTOs;

use App\Integrations\IDWise\Enums\JourneyStatus;

class JourneyResult
{
    public function __construct(
        public readonly string $journeyId,
        public readonly ?array $journeySummary = null,
        public readonly ?array $applicant = null,
        public readonly array $documents = [],
        public readonly ?array $aml = null,
        public readonly ?array $steps = null,
        public readonly ?string $referenceNumber = null,
        public readonly ?string $systemDecision = null,
        public readonly ?string $manualDecision = null,
        public readonly ?string $finalDecision = null,
        public readonly ?array $rawData = null
    ) {
    }

    public static function from(array $data): self
    {
        return new self(
            journeyId: $data['journey_id'] ?? $data['journeyId'] ?? '',
            journeySummary: $data['journey_summary'] ?? null,
            applicant: $data['applicant'] ?? null,
            documents: JourneyDocument::collection($data['documents'] ?? []),
            aml: $data['aml'] ?? null,
            steps: $data['steps'] ?? null,
            referenceNumber: $data['reference_number'] ?? null,
            systemDecision: $data['system_decision'] ?? null,
            manualDecision: $data['manual_decision'] ?? null,
            finalDecision: $data['final_decision'] ?? null,
            rawData: $data
        );
    }

    public function getAmlMatches(): array
    {
        return $this->aml['matches'] ?? [];
    }

    public function hasAmlMatches(): bool
    {
        return !empty($this->aml['matches']);
    }

    public function getStatus(): ?JourneyStatus
    {
        $decision = $this->finalDecision ?? $this->systemDecision;

        return $decision ? JourneyStatus::tryFrom($decision) : null;
    }

    public function getFinalStatus(): ?string
    {
        return $this->getStatus()?->toVerificationStatus();
    }

    public function toArray(): array
    {
        return $this->rawData ?? array_filter([
            'journey_id' => $this->journeyId,
            'journey_summary' => $this->journeySummary,
            'applicant' => $this->applicant,
            'documents' => $this->documents,
            'aml' => $this->aml,
            'steps' => $this->steps,
            'reference_number' => $this->referenceNumber,
            'system_decision' => $this->systemDecision,
            'manual_decision' => $this->manualDecision,
            'final_decision' => $this->finalDecision,
        ]);
    }

    public function getRawData(string $key = null): mixed
    {
        if ($key) {
            return $this->rawData[$key] ?? null;
        }

        return $this->rawData;
    }
}
