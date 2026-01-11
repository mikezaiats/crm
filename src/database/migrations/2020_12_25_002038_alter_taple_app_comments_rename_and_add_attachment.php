<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterTapleAppCommentsRenameAndAddAttachment extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('app_comments', function (Blueprint $table) {
            $table->string('model_type')->after('admin_user_id');
            $table->integer('model_id')->unsigned()->after('id');
            $table->string('attachment')->after('comment')->nullable();
        });

        DB::update('UPDATE app_comments SET model_id = application_id');
        DB::update("UPDATE `app_comments` SET `model_type` = 'App\\Models\\Application'");

        Schema::table('app_comments', function (Blueprint $table) {
            $table->dropForeign('application_comments_application_id_foreign');
            $table->dropColumn('application_id');
        });

        Schema::rename('app_comments', 'comments');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
