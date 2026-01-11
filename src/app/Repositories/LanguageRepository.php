<?php

namespace App\Repositories;

use App\Models\Language;
use App\Repositories\Interfaces\LanguageRepositoryInterface;
use App\Traits\Repositories\CacheableRepository;

class LanguageRepository extends BaseRepository implements LanguageRepositoryInterface
{
    use CacheableRepository;

    public $modelClass = Language::class;

    public function getDirectionByAbbreviation(string $abbreviation): string
    {
        $allLanguages = $this->getAll();

        return $allLanguages
            ->where('abbreviation', $abbreviation)
            ->value('direction', 'ltr');
    }

    public function getAllCountriesPluckNameAndId(): array
    {
        return  $this->getAllTranslated()
            ->pluck('name', 'id')
            ->toArray();
    }
}
