<?php

namespace App\Observers;

use App\Models\ProductCategory;
use App\Models\Seo;

class ProductCategoryObserver
{
    public function created(ProductCategory $productCategory)
    {
        Seo::query()->create([
            'key' => $productCategory->slug,
            'model_name' => 'ProductCategory',
            'model_id' => $productCategory->id,
            'title' => $productCategory->name,
            'description' => strip_tags($productCategory->description),
        ]);
    }

    public function saved(ProductCategory $productCategory)
    {
        Seo::query()->updateOrCreate([
            'model_name' => 'ProductCategory',
            'model_id' => $productCategory->id,
        ], [
            'key' => $productCategory->slug,
            'title' => $productCategory->name,
            'description' => strip_tags($productCategory->description),
        ]);
    }

    public function deleted(ProductCategory $productCategory)
    {
        Seo::query()->where([
            'model_name' => 'ProductCategory',
            'model_id' => $productCategory->id,
        ])->delete();
    }
}
