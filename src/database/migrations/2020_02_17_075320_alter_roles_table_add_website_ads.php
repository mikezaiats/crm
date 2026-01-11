<?php

use App\Models\AffiliateWebsite;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterRolesTableAddWebsiteAds extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('roles', function (Blueprint $table) {
            $table->json('website_ids')->after('settings');
        });

        $websites = AffiliateWebsite::query()->pluck('id')->toArray();
        $websites = json_encode($websites ?? []);

        DB::statement("UPDATE roles SET website_ids = '$websites'");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('roles', function (Blueprint $table) {
        });
    }
}
