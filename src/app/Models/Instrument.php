<?php

namespace App\Models;

use App\Models\Scopes\InstrumentScopes;

use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class Instrument extends TranslationModel
{
    use SoftDeletes;
    use InstrumentScopes;
    use TimezoneAware;
    use ActivityLog;

    public static $instruments_display_attributes = [
        'symbol' => 'Symbol',
        'contract_size' => 'Contract Size',
        'margin' => 'Margin',
        'name' => 'name',
        'spread' => 'Spread',
        'commission' => 'Commission',
        'minimum_fluctuation' => 'Minimum Fluctuation',
        'execution' => 'Execution',
        'trading_months' => 'Trading Months',
        'trading_days' => 'Trading Days',
        'trading_hours' => 'Trading Hours',
        'order_level' => 'Order Level',
        'country_id' => 'country',
        'sector' => 'Sector',
        'tick_price' => 'Tick Price',
        'listed_companies' => 'Listed Companies',
        'margin_call' => 'Margin Call',
        'aum' => 'Aum',
    ];

    public $timestamps = true;

    protected $guarded = ['id'];

    protected $perPage = 50;

    protected $translatable = ['name', 'description'];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($instrument) {
            $instrument->corporateEvent()->delete();
            $instrument->indexDividends()->delete();
            $instrument->marketReportInstruments()->delete();
            $instrument->contract()->delete();
        });
    }

    public static function getCategory($inst_id)
    {
        $instrument = Instrument::find($inst_id);

        return $instrument->product_category_id;
    }

    public function productCategory()
    {
        return $this->belongsTo(ProductCategory::class);
    }

    public function corporateEvent()
    {
        return $this->hasMany(CorporateEvent::class);
    }

    public function contract()
    {
        return $this->hasOne(Contract::class);
    }

    public function instrumentCategory()
    {
        return $this->belongsTo(InstrumentCategory::class);
    }

    public function marketReportInstruments()
    {
        return $this->hasMany(MarketReportInstrument::class);
    }

    public function indexDividends()
    {
        return $this->hasMany(IndexDividend::class);
    }
}
