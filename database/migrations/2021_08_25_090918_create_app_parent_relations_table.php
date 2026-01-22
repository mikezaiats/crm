<?php

use App\Models\Application;
use App\Models\AppRelation;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateAppParentRelationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('app_parent_relations', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('parent_app_id');
            $table->foreign('parent_app_id')->references('id')->on('applications')->onUpdate('cascade')->onDelete('cascade');
            $table->json('child_app_ids');
            $table->timestamps();
        });

        $app_parents = AppRelation::select('parent_app_id', 'closer_app_id', 'follower_app_id')->get();
        $app_parents = array_unique(array_filter(collect($app_parents->toArray())->flatten()->all()));

        foreach ($app_parents as $parent_app_id) {
            $children_apps = Application::getRelationAccounts($parent_app_id);

            if (in_array($parent_app_id, $children_apps)) {
                $key = array_key_index($parent_app_id, $children_apps);
                if ($key || $key == 0) {
                    unset($children_apps[$key]);
                }
            }

            if (count($children_apps) > 0) {
                $children_apps = json_encode(array_values($children_apps));

                DB::table('app_parent_relations')->insert(
                    [
                        'parent_app_id' => $parent_app_id,
                        'child_app_ids' => $children_apps,
                        'created_at' => now()->toDateTimeString(),
                        'updated_at' => now()->toDateTimeString(),
                    ]
                );
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('app_parent_relations');
    }
}
