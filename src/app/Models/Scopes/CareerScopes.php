<?php

namespace App\Models\Scopes;

use Illuminate\Support\Facades\DB;

trait CareerScopes
{
    public function scopeBasedCountry($query, $countryId)
    {
        return $query->where(function ($q) use ($countryId) {
            $q->whereRaw("JSON_CONTAINS(careers.countries_ids, '\"all\"', '$')");
            $q->orWhereRaw("JSON_CONTAINS(careers.countries_ids, '\"{$countryId}\"', '$')");
        });
    }

    public function scopeTitle($query, $title)
    {
        return $query->where('title', 'like', '%' . $title . '%');
    }

    public function scopeBasedWebsite($query, $domainId)
    {
        return $query->whereRaw("JSON_CONTAINS(careers.website_ids, '\"{$domainId}\"', '$')");
    }

    public function scopeGroupingByDepartment($query)
    {
        return $query->groupBy('department')->select([
            'department',
            DB::raw("CONCAT('[', GROUP_CONCAT( '{' ,
                                            '\"id\"', ':', id, ',' ,
                                            '\"title\"', ':', CONCAT('\"',`title`, '\"'), ',' ,
                                            '\"location\"', ':', CONCAT('\"',`location`, '\"'), ',' ,
                                            '\"url\"', ':', CONCAT('\"',`url`, '\"'), '}') , ']') as careers"), ]);
    }
}
