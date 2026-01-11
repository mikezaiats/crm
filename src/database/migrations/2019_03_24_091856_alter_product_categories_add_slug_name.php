<?php

use App\Models\ProductCategory;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterProductCategoriesAddSlugName extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_categories', function (Blueprint $table) {
            $table->string('slug')->unique()->nullable()->after('name');
        });
        ProductCategory::query()->update(['slug' => DB::raw("LOWER(REPLACE(name, ' ', '-'))")]);
        Schema::table('product_categories', function (Blueprint $table) {
            $table->string('slug')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('product_categories', 'slug')) {
            Schema::table('product_categories', function (Blueprint $table) {
                $table->dropColumn('slug');
            });
        }
    }
}
