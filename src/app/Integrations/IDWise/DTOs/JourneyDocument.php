<?php

namespace App\Integrations\IDWise\DTOs;

class JourneyDocument
{
    public function __construct(
        public readonly ?string $stepTitle,
        public readonly ?string $documentType,
        public readonly ?string $frontImagePath,
        public readonly ?string $backImagePath,
        public readonly array $extractedFields = []
    ) {
    }

    public static function from(array $step): self
    {
        $images = $step['images'] ?? [];

        return new self(
            stepTitle: $step['step_title'] ?? null,
            documentType: $step['document_type'] ?? null,
            frontImagePath: $images['front_image_path'] ?? null,
            backImagePath: $images['back_image_path'] ?? null,
            extractedFields: $step['extracted_fields'] ?? []
        );
    }

    public static function collection(array $documents): array
    {
        $journeyDocuments = [];

        foreach ($documents as $step) {
            $document = self::from($step);

            if ($document->hasImages()) {
                $journeyDocuments[] = $document;
            }
        }

        return $journeyDocuments;
    }

    public function hasImages(): bool
    {
        return !empty($this->frontImagePath) || !empty($this->backImagePath);
    }

    public function hasFrontImage(): bool
    {
        return !empty($this->frontImagePath);
    }

    public function hasBackImage(): bool
    {
        return !empty($this->backImagePath);
    }
}
