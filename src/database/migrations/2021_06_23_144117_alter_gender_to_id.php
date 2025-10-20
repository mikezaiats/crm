<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterGenderToId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // refactor gender in careers table
        // Schema::table('careers', function (Blueprint $table) {
        //     $table->string('gender')->change();
        // });

        // DB::statement('UPDATE careers INNER JOIN genders on careers.gender = genders.name SET careers.gender = genders.id ');

        // Schema::table('careers', function (Blueprint $table) {
        //     $table->renameColumn('gender', 'gender_id');
        // });

        // Schema::table('careers', function (Blueprint $table) {
        //     $table->unsignedInteger('gender_id')->change();
        //     $table->foreign('gender_id')->references('id')->on('genders')->onDelete('cascade')->onUpdate('cascade');
        // });

        Schema::table('company_holders', function (Blueprint $table) {
            $table->string('gender')->change();
        });

        // refactor gender in company_holders table
        DB::statement('UPDATE company_holders INNER JOIN genders on company_holders.gender = genders.name SET company_holders.gender = genders.id');

        Schema::table('company_holders', function (Blueprint $table) {
            $table->renameColumn('gender', 'gender_id');
        });

        Schema::table('company_holders', function (Blueprint $table) {
            $table->unsignedInteger('gender_id')->change();
            $table->foreign('gender_id')->references('id')->on('genders')->onDelete('cascade')->onUpdate('cascade');
        });

        // refactor gender in contacts table
        Schema::table('contacts', function (Blueprint $table) {
            $table->string('gender')->change();
        });

        DB::statement('UPDATE contacts INNER JOIN genders on contacts.gender = genders.name SET contacts.gender = genders.id');

        Schema::table('contacts', function (Blueprint $table) {
            $table->renameColumn('gender', 'gender_id');
        });

        Schema::table('contacts', function (Blueprint $table) {
            $table->unsignedInteger('gender_id')->change();
            $table->foreign('gender_id')->references('id')->on('genders')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('id', function (Blueprint $table) {
        });
    }
}
