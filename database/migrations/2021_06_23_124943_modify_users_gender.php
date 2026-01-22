<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ModifyUsersGender extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('gender')->change();
        });

        Schema::table('user_logs', function (Blueprint $table) {
            $table->string('gender')->change();
        });

        DB::statement('UPDATE users INNER JOIN genders on users.gender = genders.name SET users.gender = genders.id');

        DB::statement('UPDATE user_logs INNER JOIN genders on user_logs.gender = genders.name SET user_logs.gender = genders.id');

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('gender', 'gender_id');
        });

        Schema::table('user_logs', function (Blueprint $table) {
            $table->renameColumn('gender', 'gender_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('gender_id')->change();
            $table->foreign('gender_id')->references('id')->on('genders')->onUpdate('cascade')->onDelete('cascade');
        });

        Schema::table('user_logs', function (Blueprint $table) {
            $table->unsignedInteger('gender_id')->change();
            $table->foreign('gender_id')->references('id')->on('genders')->onUpdate('cascade')->onDelete('cascade');
        });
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
