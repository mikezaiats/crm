<?php

use App\Models\SuspendedApplication;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateSuspendedApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('suspended_applications', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id');
            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedInteger('application_status_tag_id')->nullable();
            $table->foreign('application_status_tag_id')->references('id')->on('application_status_tags')->onDelete('cascade')->onUpdate('cascade');
            $table->string('comment')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        //get suspended applications
        $suspended_apps = DB::select('SELECT * FROM `applications` WHERE suspended = 1');

        //migrate suspended application in new table
        foreach ($suspended_apps as $suspended_app) {
            SuspendedApplication::insert([
                'application_id' => $suspended_app->id,
                'created_at' => now(),
            ]);
        }

        //      drop suspended column from applications table
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn('suspended');
        });
    }

    public function down()
    {
        Schema::dropIfExists('suspended_applications');
    }
}
