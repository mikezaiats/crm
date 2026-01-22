<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterProductCategoriesAddNewColomns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_categories', function (Blueprint $table) {
            $table->integer('order')->unsigned()->default(0)->after('featured');
            $table->enum('theme', ['white', 'light', 'dark'])->default('dark')->nullable()->after('websites');
            $table->string('thumbnail')->nullable()->after('bg_banner');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_categories', function (Blueprint $table) {
            $table->dropColumn('thumbnail');
        });
    }
}
