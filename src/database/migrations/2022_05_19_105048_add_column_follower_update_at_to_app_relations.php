<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddColumnFollowerUpdateAtToAppRelations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('app_relations', function (Blueprint $table) {
            $table->dateTime('follower_updated_at')->nullable();
        });

        DB::statement('UPDATE app_relations SET app_relations.follower_updated_at  = app_relations.created_at WHERE app_relations.follower_app_id IS  NOT NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('app_relations', function (Blueprint $table) {
            $table->dropColumn('follower_updated_at');
        });
    }
}
