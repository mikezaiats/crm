<?php

namespace App\Integrations\IDWise\Enums;

enum JourneyStatus: string
{
    case COMPLETE = 'Complete';
    case INCOMPLETE = 'Incomplete';
    case REFER = 'Refer';
    case REJECTED = 'Rejected';
    case APPROVED = 'Approved';

    /**
     * Get the description for the status.
     */
    public function description(): string
    {
        return match ($this) {
            self::COMPLETE => 'The journey has been successfully completed.',
            self::INCOMPLETE => 'The journey has not been completed yet (the user did not finish all steps).',
            self::REFER => 'At least one of the steps has failed, and the journey needs to be referred for a manual review.',
        };
    }

    /**
     * Check if the journey is complete.
     */
    public function isComplete(): bool
    {
        return $this === self::COMPLETE;
    }

    /**
     * Check if the journey is incomplete.
     */
    public function isIncomplete(): bool
    {
        return $this === self::INCOMPLETE;
    }

    /**
     * Check if the journey needs manual review.
     */
    public function needsReview(): bool
    {
        return $this === self::REFER;
    }

    public function isApproved(): bool
    {
        return $this === self::COMPLETE;
    }

    /**
     * Map to verification status.
     */
    public function toVerificationStatus(): string
    {
        return match ($this) {
            self::COMPLETE, self::APPROVED, => 'Approved',
            self::INCOMPLETE , 'Incomplete' => 'Incomplete',
            self::REJECTED => 'Rejected',
            default => 'Pending',
        };
    }
}
