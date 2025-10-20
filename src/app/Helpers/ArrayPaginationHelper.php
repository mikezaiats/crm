<?php

namespace App\Helpers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class ArrayPaginationHelper
{
    /**
     * Convert array to paginator
     *
     * @var array (arrayData) -- required
     *
     * @return Illuminate\Pagination\LengthAwarePaginator
     */
    public static function paginate(Request $request, $arrayData = [], $orderBy = null, $perPage = 50)
    {
        // Get current page form url e.x. &page=1
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        // Create a new Laravel collection from the array data
        $itemCollection = collect($arrayData);

        if ($orderBy) {
            $itemCollection = $itemCollection->sortBy($orderBy)->reverse();
        }

        // Slice the collection to get the items to display in current page
        $currentPageItems = $itemCollection->slice(($currentPage * $perPage) - $perPage, $perPage)->all();

        // Create our paginator and pass it to the view
        $paginatedItems = new LengthAwarePaginator($currentPageItems, count($itemCollection), $perPage);

        // set url path for generted links
        $paginatedItems->setPath($request->url());

        return $paginatedItems;
    }
}
