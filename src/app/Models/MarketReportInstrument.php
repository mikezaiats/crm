<?php

namespace App\Models;

use App\Models\Scopes\MarketReportInstrumentScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class MarketReportInstrument extends TranslationModel
{
    use SoftDeletes;
    use MarketReportInstrumentScopes;
    use TimezoneAware;
    use ActivityLog;

    public static $columns = [
        '0' => 'full width',
        '1' => 'tow columns',
    ];

    public static $comments = [
        'moving_average_up' => 'Moving Average cross the price line up',
        'moving_average_down' => 'Moving Average cross the price line Down',
        'channel_up' => 'Channel Up',
        'channel_down' => 'Channel Down',
        'rsi_sold' => 'RSI over sold',
        'rsi_bought' => 'RSI over bought',
        'rsi_below' => 'RSI below',
        'rsi_above' => 'RSI above',
        'support_level' => 'Strong Support Levels',
        'resistance_level' => 'Strong Resistance Levels ',
        'asc_triangle' => 'Ascending Triangle',
        'des_triangle' => 'Descending Triangle',
        'triangle' => 'Triangle',
        'fall_wedge' => 'Falling Wedge',
        'rise_wedge' => 'Rising Wedge',
        'rectangle' => 'Rectangle',
        'head_shoulders' => 'Head and Shoulders',
        'inv_head_shoulders' => 'Inverse Head and Shoulders',
        'triple_top' => 'Triple Top',
        'triple_bot' => 'Triple Bottom',
        'flag' => 'Flag',
        'pennant' => 'Pennant',
        'double_top' => 'Double Top',
        'double_bot' => 'Double Bottom',
    ];

    public static $trends = [
        'uptrend' => 'up trend',
        'downtrend' => 'down trend',
        'sideways' => 'sideways',
    ];

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $casts = [
        'technical_analysis' => 'array',
        'outlook_analysis' => 'array',
    ];

    protected $translatable = [
        'description',
        'fundamental',
        'outlook',
        'title',
        'image',
        'outlook_analysis',
    ];

    public function marketReport()
    {
        return $this->belongsTo(MarketReport::class);
    }

    public function instrument()
    {
        return $this->belongsTo(Instrument::class);
    }
}
