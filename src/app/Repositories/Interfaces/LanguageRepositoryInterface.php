<?php

namespace App\Repositories\Interfaces;

/**
 * @mixin BaseRepositoryInterface
 */
interface LanguageRepositoryInterface
{
    /**
     * @param string $abbreviation
     * @return string
     */
    public function getDirectionByAbbreviation(string $abbreviation): string;

    public function getAllCountriesPluckNameAndId(): array;
}
