<?php

namespace App\Models\Scopes;

trait AmlResultScopes
{
    public function scopeSearch($query, $search)
    {
        # search in result json column
        return $query->where('result', 'like', "%$search%");
    }

    public function scopeByUserApplicationId($query, $userApplicationId)
    {
        return $query->whereHas('user', function ($query) use ($userApplicationId) {
            $query->where('application_id', $userApplicationId);
        });
    }

    public function scopeByType($query, $type)
    {
        return $query->where('result', 'like', "%$type%");
    }

    public function scopeByEntity($query, $entity)
    {
        return $query->whereHas('user', function ($query) use ($entity) {
            $query->whereHas('application', function ($query) use ($entity) {
                $query->whereHas('affiliateWebsite', function ($query) use ($entity) {
                    $query->whereHas('regulationEntity', function ($query) use ($entity) {
                        $query->whereIn('id', $entity);
                    });
                });
            });
        });
    }

    public function scopeByCountries($query, $country)
    {
        return $query->whereHas('user', function ($query) use ($country) {
            $query->whereIn('country_id', $country);
        });
    }

    public function scopeByNationalities($query, $nationality)
    {
        return $query->whereHas('user', function ($query) use ($nationality) {
            $query->whereIn('citizenship_id', $nationality);
        });
    }

    public function scopeByAppIds($query, $ids)
    {
        return $query->whereHas('user', function ($query) use ($ids) {
            $query->whereIntegerInRaw('application_id', explode(',', (string) $ids));
        });
    }
}
