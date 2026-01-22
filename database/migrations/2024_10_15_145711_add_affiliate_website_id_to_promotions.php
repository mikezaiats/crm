<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('promotions', function (Blueprint $table) {
            $table->unsignedInteger('entity_id')->after('agent_app_ids')->nullable();
            $table->foreign('entity_id')->references('id')->on('regulation_entities');
            $table->index('entity_id');
        });

        $promos = DB::table('promotions')->get();
        foreach ($promos as $promo) {
            $entities = json_decode($promo->entities, true);
            if (is_array($entities) && count($entities) > 0) {
                $websiteId = $entities[0] ?? null;
                if ($websiteId) {
                    DB::table('promotions')->where('id', $promo->id)->update(['entity_id' => $websiteId]);
                }
            }
        }

        Schema::table('promotions', function (Blueprint $table) {
            $table->dropColumn('entities');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('promotions', function (Blueprint $table) {
        });
    }
};
