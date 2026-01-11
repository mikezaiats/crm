<?php

namespace App\Repositories\Interfaces;

interface CountryRepositoryInterface
{
    /**
     * Get all countries with translated.
     */
    public function getAllCountries($locale = null): array;

    /**
     * Get all countries with translated.
     */
    public function getAllActiveCountries($locale = null): array;

    /**
     * Get all countries with translated.
     */
    public function getAllActiveCitizenships($locale = null): array;

    /**
     * Get all countries with translated and pluck name and id .
     */
    public function getAllCountriesPluckNameAndId($locale = null): array;

    /**
     * Get all countries with translated and pluck name and id .
     */
    public function getAllCitizenshipsPluckNameAndId(): array;

    /**
     * Get all active countries array pluck name and id with translated.
     */
    public function getAllActiveCountriesPluckNameAndId($locale = null, $all = false): array;

    /**
     * Get all active citizenships with translated and pluck name and id.
     */
    public function getAllActiveCitizenshipsPluckNameAndId($locale = null, $all = false): array;

    /**
     * Get all countries with translated based website .
     */
    public function getAllActiveBasedWebsite($with = []): mixed;

    /**
     * Get all countries based regions .
     */
    public function getAllCountriesGroupedByRegion(): mixed;
}
