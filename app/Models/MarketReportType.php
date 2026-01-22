<?php

namespace App\Models;

use App\Models\Scopes\MarketReportTypeScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\SoftDeletes;

class MarketReportType extends TranslationModel
{
    use SoftDeletes;
    use MarketReportTypeScopes;
    use Sluggable;
    use TimezoneAware;
    use ActivityLog;

    public static $statuses = [
        '1' => 'Active',
        '0' => 'Inactive',
    ];

    public static $market_report_routes = [
        'market-analysis' => [
            'us-session',
            'eu-session',
            'bespoke',
        ],
        'our-insights' => [
            'announcements',
            'holidays',
        ],
        'blogs' => [
            'blogs',
        ],
        'market-trends' => [
            'market-trends',
        ],
    ];

    protected $guarded = ['id'];

    protected $translatable = ['display_name'];

    protected $perPage = 50;

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($type) {
            foreach ($type->marketReports()->get() as $market_report) {
                $market_report->marketReportInstruments()->delete();
            }
            $type->marketReports()->delete();
        });
    }

    public static function getMailableReports()
    {
        return self::query()->where(['mailable' => '1'])->pluck('type')->toArray();
    }

    public static function getMailableMarketReports()
    {
        return self::getTranslatedContent(self::query()->where('mailable', '1')->get(), session('locale'));
    }

    public function sluggable(): array
    {
        return [
            'type' => [
                'source' => 'type',
            ],
        ];
    }

    public function marketReports()
    {
        return $this->hasMany(MarketReport::class);
    }
}
