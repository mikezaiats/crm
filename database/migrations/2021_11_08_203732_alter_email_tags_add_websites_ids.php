<?php

use App\Models\AffiliateWebsite;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterEmailTagsAddWebsitesIds extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('email_tags', function (Blueprint $table) {
            $table->json('websites_ids')->after('type');
        });

        $email_tags = DB::select('SELECT * FROM `email_tags`');
        foreach ($email_tags as $tag) {
            if (strpos($tag->key, 'Australia')) {
                $website = AffiliateWebsite::query()->where('id', '1')->pluck('id')->toArray();
                $website = json_encode(preg_replace('/(\w+):/i', '"\1":', $website));

                DB::statement("UPDATE email_tags SET websites_ids = '$website' WHERE id = '$tag->id' ");
            } elseif (strpos($tag->key, 'Vincent')) {
                $website = AffiliateWebsite::query()->where('id', '3')->pluck('id')->toArray();
                $website = json_encode(preg_replace('/(\w+):/i', '"\1":', $website));

                DB::statement("UPDATE email_tags SET websites_ids = '$website' WHERE id = '$tag->id' ");
            } else {
                $websites = AffiliateWebsite::query()->pluck('id')->toArray();
                $websites = json_encode(preg_replace('/(\w+):/i', '"\1":', $websites));

                DB::statement("UPDATE email_tags SET websites_ids = '$websites' WHERE id = '$tag->id' ");
            }
        }
    }

    public function down()
    {
    }
}
