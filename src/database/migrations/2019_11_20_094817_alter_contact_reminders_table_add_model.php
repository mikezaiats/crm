<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterContactRemindersTableAddModel extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contact_reminders', function (Blueprint $table) {
            $table->string('model')->default('Application');
            $table->dropForeign('contact_reminders_user_application_id_foreign');
            $table->renameColumn('user_application_id', 'model_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contact_reminders', function (Blueprint $table) {
        });
    }
}
