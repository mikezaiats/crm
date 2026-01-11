<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterUserJscsChangeTitleToUserTitleId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //update title on user_jscs table
        DB::statement('UPDATE user_jscs INNER JOIN user_titles on user_jscs.title = user_titles.name SET user_jscs.title = user_titles.id');

        Schema::table('user_jscs', function (Blueprint $table) {
            $table->renameColumn('title', 'user_title_id');
        });

        Schema::table('user_jscs', function (Blueprint $table) {
            $table->unsignedInteger('user_title_id')->change();
            $table->foreign('user_title_id')->references('id')->on('user_titles')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user_title_id', function (Blueprint $table) {
        });
    }
}
