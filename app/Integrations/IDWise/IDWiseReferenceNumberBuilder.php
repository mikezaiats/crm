<?php

namespace App\Integrations\IDWise;

use App\Models\Application;
use App\Models\CompanyAuthorizedIndividual;
use App\Models\CompanyAuthorizedSignatory;
use App\Models\CompanyHoldersOwners;
use App\Models\CompanyManager;
use App\Models\User;

class IDWiseReferenceNumberBuilder
{
    /**
     * Build a reference number for IDWise journey.
     */
    public static function build(string $modelClass, int $modelId): string
    {
        $prefix = self::getPrefix($modelClass);

        return $prefix . $modelId;
    }

    /**
     * Parse a reference number to extract model class and ID.
     */
    public static function parse(string $referenceNumber): array
    {
        $prefixes = [
            'HOLDER-' => CompanyHoldersOwners::class,
            'MANAGER-' => CompanyManager::class,
            'SIGNATORY-' => CompanyAuthorizedSignatory::class,
            'INDIVIDUAL-' => CompanyAuthorizedIndividual::class,
            'USER-' => User::class,
        ];

        foreach ($prefixes as $prefix => $modelClass) {
            if (str_starts_with($referenceNumber, $prefix)) {
                $modelId = (int) str_replace($prefix, '', $referenceNumber);

                return [$modelClass, $modelId];
            }
        }

        return [Application::class, (int) $referenceNumber];
    }

    /**
     * Get the prefix for a given model class.
     */
    private static function getPrefix(string $modelClass): string
    {
        return match ($modelClass) {
            CompanyHoldersOwners::class => 'HOLDER-',
            CompanyManager::class => 'MANAGER-',
            CompanyAuthorizedSignatory::class => 'SIGNATORY-',
            CompanyAuthorizedIndividual::class => 'INDIVIDUAL-',
            User::class => 'USER-',
            default => '',
        };
    }
}
