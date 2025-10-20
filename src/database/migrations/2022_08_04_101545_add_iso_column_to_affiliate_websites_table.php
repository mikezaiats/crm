<?php

use App\Models\AffiliateWebsite;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::whenTableHasColumn('affiliate_websites', 'site_name', function (Blueprint $table) {
            $table->dropColumn('site_name');
        });

        Schema::whenTableDoesntHaveColumn('affiliate_websites', 'site_name', function (Blueprint $table) {
            $table->string('site_name')->after('name');
        });

        Schema::whenTableDoesntHaveColumn('affiliate_websites', 'iso', function (Blueprint $table) {
            $table->string('iso')->after('site_name');
        });

        foreach (AffiliateWebsite::all() as $website) {
            $website->update([
                'site_name' => $website->name,
                'iso' => Str::after($website->name, '.com.')
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::whenTableDoesntHaveColumn('affiliate_websites', 'site_name', function (Blueprint $table) {
            $table->string('site_name');

            AffiliateWebsite::query()->update([
                'site_name' => DB::raw('name')
            ]);
        });

        Schema::table('affiliate_websites', function (Blueprint $table) {
            $table->dropColumn('iso');
        });
    }
};
