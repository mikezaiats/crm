<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddAffiliateWebsiteIdToMtGroupSpecsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('mt_group_specs', function (Blueprint $table) {
            $table->unsignedInteger('affiliate_website_id')->nullable()->after('websites');
            $table->foreign('affiliate_website_id')->references('id')->on('affiliate_websites');
        });

        $mt_specs = DB::table('mt_group_specs')->get();

        foreach ($mt_specs as $value) {
            if (json_decode($value->websites)) {
                $website = json_decode($value->websites);

                DB::table('mt_group_specs')->where('id', $value->id)->update(['affiliate_website_id' => $website[0]]);
            }
        }

        Schema::table('mt_group_specs', function (Blueprint $table) {
            $table->dropColumn('websites');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('mt_group_specs', function (Blueprint $table) {
        });
    }
}
