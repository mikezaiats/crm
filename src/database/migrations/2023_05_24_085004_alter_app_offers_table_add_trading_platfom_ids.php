<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\AppOffer;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        # drop trading_platform_id from app_offers and app_offers_log with foreign keys
        DB::statement('ALTER TABLE app_offers DROP CONSTRAINT app_offers_trading_platform_id_foreign');
        DB::statement('ALTER TABLE app_offers_log DROP CONSTRAINT app_offers_log_trading_platform_id_foreign');

        Schema::table('app_offers', function (Blueprint $table) {
            $table->json('trading_platform_ids')->nullable()->after('trading_platform_id');
            $table->unsignedInteger('trading_platform_id')->change()->nullable();
        });

        Schema::table('app_offers_log', function (Blueprint $table) {
            $table->json('trading_platform_ids')->nullable()->after('trading_platform_id');
            $table->unsignedInteger('trading_platform_id')->change()->nullable();
        });

        # fill new trading_platform_ids field with trading_platform_id value
        $app_offers = AppOffer::query()->get();
        foreach ($app_offers as $app_offer) {
            $app_offer->trading_platform_ids = [json_encode($app_offer->trading_platform_id)];
            $app_offer->save();
        }

        Schema::table('app_offers', function (Blueprint $table) {
            $table->dropColumn('trading_platform_id');
        });

        Schema::table('app_offers_log', function (Blueprint $table) {
            $table->dropColumn('trading_platform_id');
        });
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
