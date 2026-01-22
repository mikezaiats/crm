<?php

namespace App\Traits;

use App\Models\AffiliateWebsite;
use Illuminate\Database\Eloquent\Model;

trait IngotTrait
{
    /**
     * to get data based on affiliate websites
     *
     * @param  Model  $model
     * @param  array  $specs
     */
    public static function getData(Model $model, $specs = []): object
    {
        $select_arr = $specs['select_arr'] ?? [];
        $host = $specs['host'] ?? [];
        $where_arr = $specs['where_arr'] ?? [];
        $where_scopes = $specs['where_scopes'] ?? [];
        $where_not_equal = $specs['where_not_equal'] ?? [];
        $or_where_in_arr = $specs['or_where_in_arr'] ?? [];
        $where_in_arr = $specs['where_in_arr'] ?? [];
        $where_not_in_arr = $specs['where_not_in_arr'] ?? [];
        $where_json_contains = $specs['where_json_contains'] ?? [];
        $where_json_or_contains = $specs['where_json_or_contains'] ?? [];
        $with_relations = $specs['with_relations'] ?? [];
        $limit = $specs['limit'] ?? PHP_INT_MAX;
        $paginate = $specs['paginate'] ?? false;
        $paginate_limit = $specs['paginate_limit'] ?? 50;
        $order_by = $specs['order_by'] ?? null;
        $order_by_type = $specs['order_by_type'] ?? 'desc';

        if (auth()->user() && !$host) {
            $host = auth()->user()?->application?->affiliateWebsite?->name;
        }

        $host = (!empty($host) ? $host : request()->getHost());
        $host = str_ireplace(['http://', 'https://'], '', $host);

        $affiliate_website_id = AffiliateWebsite::getAffiliateWebsiteId($host);

        $website_data = $model::whereJsonContains('websites', (string) $affiliate_website_id);

        if (!empty($where_json_contains)) {
            $website_data->where(function ($q) use ($where_json_contains) {
                foreach ($where_json_contains as $key => $value) {
                    $q->where(function ($w) use ($key, $value) {
                        foreach ($value as $item) {
                            if ($item) {
                                $w->orWhereJsonContains($key, (string) $item);
                            }
                        }
                    });
                }
            });
        }

        if (!empty($where_json_or_contains)) {
            $website_data->where(function ($q) use ($where_json_or_contains) {
                $first = true;
                foreach ($where_json_or_contains as $key => $value) {
                    if ($first) {
                        $q->where(function ($w) use ($key, $value) {
                            foreach ($value as $item) {
                                $w->orWhereJsonContains($key, (string) $item);
                            }
                        });
                        $first = false;
                    } else {
                        $q->orWhere(function ($w) use ($key, $value) {
                            foreach ($value as $item) {
                                $w->orWhereJsonContains($key, (string) $item);
                            }
                        });
                    }
                }
            });
        }

        if (!empty($where_arr)) {
            $website_data->where($where_arr);
        }

        if (!empty($where_scopes)) {
            $website_data->where(function ($query) use ($where_scopes) {
                foreach ($where_scopes as $value) {
                    $scope = $value['scope'];
                    $query->$scope($value['value']);
                }
            });
        }

        if (!empty($where_not_equal)) {
            $website_data->where(function ($query) use ($where_not_equal) {
                foreach ($where_not_equal as $key => $value) {
                    $query->where($key, '!=', $value);
                }
            });
        }

        if (!empty($where_in_arr)) {
            $website_data->where(function ($query) use ($where_in_arr) {
                foreach ($where_in_arr as $key => $value) {
                    $query->whereIn($key, $value);
                }
            });
        }

        if (!empty($or_where_in_arr)) {
            $website_data->orWhere(function ($query) use ($or_where_in_arr) {
                foreach ($or_where_in_arr as $key => $value) {
                    $query->whereIn($key, $value);
                }
            });
        }

        if (!empty($where_not_in_arr)) {
            $website_data->where(function ($query) use ($where_not_in_arr) {
                foreach ($where_not_in_arr as $key => $value) {
                    $query->whereNotIn($key, $value);
                }
            });
        }

        if ($order_by) {
            $website_data->orderBy($order_by, $order_by_type);
        }

        if ($with_relations) {
            $website_data->with($with_relations);
        }

        if ($paginate) {
            $website_data = $website_data->paginate($paginate_limit);
        } elseif ($select_arr) {
            $website_data = $website_data->select($select_arr)->get();
        } else {
            $website_data = $website_data->take($limit)->get();
        }

        return $website_data;
    }
}
