<?php

namespace App\Repositories;

use App\Models\Country;
use App\Repositories\Interfaces\CountryRepositoryInterface;
use App\Traits\Repositories\CacheableRepository;

class CountryRepository extends BaseRepository implements CountryRepositoryInterface
{
    use CacheableRepository;

    public $modelClass = Country::class;

    public function getAllCountries($locale = null): array
    {
        return $this->getAllTranslated(locale: $locale)->toArray();
    }

    public function getAllActiveCountries($locale = null): array
    {
        return $this->getAllTranslated(locale: $locale)
            ->filter(function ($country) {
                $websiteCountries = $country->websites;

                if (is_null($websiteCountries) || !is_array($websiteCountries)) {
                    return false;
                }

                return true;
            })
            ->toArray();
    }

    public function getAllActiveCitizenships($locale = null): array
    {
        return $this->getAllTranslated(locale: $locale)
            ->filter(function ($country) {
                $websiteNationalities = $country->nationalities_websites;

                if (is_null($websiteNationalities) || !is_array($websiteNationalities)) {
                    return false;
                }

                return true;
            })
            ->toArray();
    }

    public function getAllCountriesPluckNameAndId($locale = null): array
    {
        return $this->getAllTranslated(locale: $locale)
            ->pluck('name', 'id')
            ->toArray();
    }

    public function getAllCitizenshipsPluckNameAndId($locale = null): array
    {
        return $this->getAllTranslated(locale: $locale)
            ->pluck('nationality', 'id')
            ->toArray();
    }

    public function getAllActiveCountriesPluckNameAndId($locale = null, $all = false): array
    {
        $currentWebsite = site_current();

        if ($all) {
            return $this->getAllTranslated(locale:$locale)
                ->filter(function ($country) {
                    $websiteCountries = $country->websites;

                    if (is_null($websiteCountries) || !is_array($websiteCountries)) {
                        return false;
                    }

                    return count($websiteCountries) > 0;
                })
                ->pluck('name', 'id')
                ->sort()
                ->toArray();
        } else {
            return $this->getAllTranslated(locale: $locale)
                ->filter(function ($country) use ($currentWebsite) {
                    $websiteCountries = $country->websites;

                    if (auth()->check() && auth()->user()?->country_id === $country->id) {
                        return true;
                    }

                    if (is_null($websiteCountries) || !is_array($websiteCountries)) {
                        return false;
                    }

                    if (in_array('all', $websiteCountries)) {
                        return true;
                    }

                    return in_array($currentWebsite?->id, $websiteCountries);
                })
                ->pluck('name', 'id')
                ->sort()
                ->toArray();
        }
    }

    public function getAllActiveCitizenshipsPluckNameAndId($locale = null, $all = false): array
    {
        $currentWebsite = site_current();

        if ($all) {
            return $this->getAllTranslated(locale:$locale)
                ->filter(function ($country) {
                    $websiteNationalities = $country->nationalities_websites;

                    if (is_null($websiteNationalities) || !is_array($websiteNationalities)) {
                        return false;
                    }

                    return count($websiteNationalities) > 0;
                })
                ->pluck('nationality', 'id')
                ->sort()
                ->toArray();
        } else {
            return $this->getAllTranslated()
                ->filter(function ($country) use ($currentWebsite) {
                    $websiteCountries = $country->nationalities_websites;

                    if (auth()->check() && auth()->user() ?->citizenship_id === $country->id) {
                        return true;
                    }

                    if (is_null($websiteCountries) || !is_array($websiteCountries)) {
                        return false;
                    }

                    if (in_array('all', $websiteCountries)) {
                        return true;
                    }

                    return in_array($currentWebsite?->id, $websiteCountries);
                })
                ->pluck('nationality', 'id')
                ->sort()
                ->toArray();
        }
    }

    public function getAllActiveBasedWebsite($with = []): mixed
    {
        $currentWebsite = site_current();

        return $this->getAllTranslated(with: $with)
            ->filter(function ($country) use ($currentWebsite) {
                $websiteCountries = $country->websites;

                if (is_null($websiteCountries) || !is_array($websiteCountries)) {
                    return false;
                }

                if (in_array('all', $websiteCountries)) {
                    return true;
                }

                return in_array($currentWebsite?->id, $websiteCountries);
            });
    }

    public function getAllCountriesGroupedByRegion($locale = null): mixed
    {
        return $this->getAllTranslated(locale: $locale)->groupBy('region');
    }
}
