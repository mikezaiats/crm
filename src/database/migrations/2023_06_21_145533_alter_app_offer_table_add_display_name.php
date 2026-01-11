<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\AppOffer;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('app_offers', function (Blueprint $table) {
            $table->string('display_name')->nullable()->after('id');
        });

        Schema::table('app_offers_log', function (Blueprint $table) {
            $table->string('display_name')->nullable()->after('id');
        });

        $app_offers = AppOffer::query()->get();

        foreach ($app_offers as $app_offer) {
            $app_offer->display_name = $app_offer->ScenarioGroups ?? null;
            $app_offer->save();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
};
