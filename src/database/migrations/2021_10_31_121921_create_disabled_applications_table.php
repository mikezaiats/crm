<?php

use App\Models\DisabledApplication;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateDisabledApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('disabled_applications', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('application_id');
            $table->foreign('application_id')->references('id')->on('applications')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedInteger('application_status_tag_id')->nullable();
            $table->foreign('application_status_tag_id')->references('id')->on('application_status_tags')->onDelete('cascade')->onUpdate('cascade');
            $table->string('comment')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        //get disabled applications
        $disabled_apps = DB::select('SELECT * FROM `applications` WHERE disabled = 1');

        //migrate disabled application in new table
        foreach ($disabled_apps as $disabled_app) {
            DisabledApplication::insert([
                'application_id' => $disabled_app->id,
                'created_at' => now(),
            ]);
        }

        //drop disabled column from applications table
        Schema::table('applications', function (Blueprint $table) {
            $table->dropColumn('disabled');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('disabled_applications');
    }
}
