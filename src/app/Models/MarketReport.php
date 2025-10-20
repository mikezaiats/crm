<?php

namespace App\Models;

use App\Models\Scopes\MarketReportScopes;

use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\SoftDeletes;

class MarketReport extends TranslationModel
{
    use SoftDeletes;
    use MarketReportScopes;
    use IngotTrait;
    use Sluggable;
    use TimezoneAware;
    use ActivityLog;

    public static $statuses = [
        '1' => 'Published',
        '0' => 'Draft',
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $translatable = ['title', 'contents', 'sub_contents'];

    protected $casts = [
        'email_sent' => 'boolean',
    ];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($market_report) {
            $market_report->marketReportInstruments()->delete();
        });
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title',
            ],
        ];
    }

    public function getPreviewRoute()
    {
        $reportType = $this->marketReportType->type;
        $reportRouteName = $this->getReportRouteName($reportType);

        if ($reportRouteName) {
            return route($reportRouteName, [
                'slug' => $this->slug,
                'report_type' => $reportType,
                'preview' => 1,
            ]);
        }
    }

    public function marketReportType()
    {
        return $this->belongsTo(MarketReportType::class);
    }

    public function marketReportInstruments()
    {
        return $this->hasMany(MarketReportInstrument::class);
    }

    private function getReportRouteName($reportType)
    {
        $reportRouteName = null;
        $reportRoutes = MarketReportType::$market_report_routes;
        if ($reportType) {
            foreach ($reportRoutes as $repRoute => $repTypes) {
                if (in_array($reportType, $repTypes)) {
                    $reportRouteName = $repRoute;
                }
            }
        }

        return $reportRouteName;
    }
}
