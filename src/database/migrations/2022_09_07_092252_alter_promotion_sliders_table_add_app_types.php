<?php

use App\Models\AppType;
use App\Models\PromotionSlider;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('promotion_sliders', function (Blueprint $table) {
            $table->json('app_types')->after('countries')->nullable();
        });

        PromotionSlider::query()->update([
            'app_types' => AppType::query()->pluck('id')->toArray(),
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('promotion_sliders', function (Blueprint $table) {
            $table->dropColumn(['app_types']);
        });
    }
};
