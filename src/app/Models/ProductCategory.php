<?php

namespace App\Models;

use App\Models\Scopes\ProductCategoryScopes;

use App\Traits\IngotTrait;
use App\Traits\TimezoneAware;
use App\Traits\ActivityLog;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProductCategory extends TranslationModel
{
    use SoftDeletes;
    use ProductCategoryScopes;
    use IngotTrait;
    use TimezoneAware;
    use ActivityLog;

    public static $category_examples = [
        'agriculture' => ['Corn', 'Soymeal', 'Wheat'],
        'energies' => ['Natural Gas', 'Brent Oil', 'WTI Oil'],
        'metals' => ['Gold', 'Copper', 'Silver'],
        'stocks' => ['Facebook', 'Lyft', 'Snap'],
        'indices' => ['DAX 40', 'S&P 500', 'NASDAQ 100'],
        'etfs' => ['GOVT', 'FIVG', 'SDOW'],
        'currencies' => ['EURUSD', 'GBPUSD', 'USDCAD'],
        'cryptocurrencies' => ['BTCUSD', 'LTCUSD', 'XPRUSD'],
    ];

    protected $guarded = ['id'];

    public $available_themes = ['white', 'light', 'dark'];

    protected $perPage = 50;

    protected $translatable = ['name', 'description', 'notes'];

    public static function boot()
    {
        parent::boot();

        static::deleting(function ($category) {
            // delete children's
            foreach ($category->instruments()->get() as $instrument) {
                $instrument->corporateEvent()->delete();
                $instrument->indexDividends()->delete();
                $instrument->marketReportInstruments()->delete();
                $instrument->contract()->delete();
            }
            // delete relations
            $category->instruments()->delete();
            $category->corporateEvents()->delete();
        });
    }

    public static function getCategories()
    {
        $origin_products = ProductCategory::query()->where('parent_category_id', null)->pluck('id')->toArray();
        $parent_products = ProductCategory::query()->where('parent_category_id', '!=', null)->pluck('parent_category_id')->toArray();
        $origin_final_products = array_diff($origin_products, $parent_products);

        $kids_products = ProductCategory::query()->where('parent_category_id', '!=', null)->pluck('id')->toArray();
        $kids_final_products = array_diff($kids_products, $parent_products);
        $categories = self::whereIn('id', $kids_final_products)->orWhereIn('id', $origin_final_products)->get();

        return $categories;
    }

    public static function getSharesCategories()
    {
        $shares_id = ProductCategory::query()->where('name', 'stocks')->value('id');
        $region_shares = ProductCategory::query()->where('parent_category_id', $shares_id)->pluck('id')->toArray();
        $country_shares = ProductCategory::whereIn('parent_category_id', $region_shares)->get();

        return $country_shares;
    }

    public static function getAvailableProductCategories()
    {
        return self::getTranslatedContent(self::getData(new ProductCategory(), [
            'with_relations' => ['translations'],
        ]), session('locale'));
    }

    public static function getParentAvailableProductCategories()
    {
        return self::getTranslatedContent(self::getData(new ProductCategory(), [
            'where_arr' => ['parent_category_id' => null],
            'with_relations' => ['translations'],
        ]), session('locale'));
    }

    public function parent()
    {
        return $this->belongsTo(ProductCategory::class, 'parent_category_id');
    }

    public function instruments()
    {
        return $this->hasMany(Instrument::class);
    }

    public function corporateEvents()
    {
        return $this->hasMany(CorporateEvent::class);
    }
}
