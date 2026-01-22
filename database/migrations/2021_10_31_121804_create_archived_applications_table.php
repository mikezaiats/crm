<?php

use App\Models\ArchivedApplication;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateArchivedApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('archived_applications', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id');
            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedInteger('application_status_tag_id')->nullable();
            $table->foreign('application_status_tag_id')->references('id')->on('application_status_tags')->onDelete('cascade')->onUpdate('cascade');
            $table->enum('by_request', ['0', '1'])->default('0');
            $table->enum('retainable', ['0', '1'])->default('0');
            $table->string('comment')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });

        //get archived applications
        $archived_apps = DB::select('SELECT * FROM `applications` WHERE archived = 1');

        //migrate archived application in new table
        foreach ($archived_apps as $archived_app) {
            ArchivedApplication::insert([
                'application_id' => $archived_app->id,
                'created_at' => now(),
            ]);
        }

        //drop archived column from applications table
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn('archived');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('archived_applications');
    }
}
