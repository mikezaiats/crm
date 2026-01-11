<?php

namespace App\Observers;

use App\Models\MarketReport;
use App\Models\Seo;

class MarketReportObserver
{
    public function created(MarketReport $marketReport)
    {
        Seo::query()->create([
            'key' => $marketReport->marketReportType->type.'-'.$marketReport->id,
            'model_name' => 'MarketReport',
            'model_id' => $marketReport->id,
            'title' => $marketReport->title,
            'description' => $marketReport->sub_contents,
        ]);
    }

    public function saved(MarketReport $marketReport)
    {
        Seo::query()->updateOrCreate([
            'model_name' => 'MarketReport',
            'model_id' => $marketReport->id,
        ], [
            'key' => $marketReport->marketReportType->type.'-'.$marketReport->id,
            'title' => $marketReport->title,
            'description' => strip_tags($marketReport->sub_contents),
        ]);
    }

    public function deleted(MarketReport $marketReport)
    {
        Seo::query()->where([
            'model_name' => 'MarketReport',
            'model_id' => $marketReport->id,
        ])->delete();
    }
}
