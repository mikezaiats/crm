<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableContactRequestsAddCascaseOnDelete extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contact_requests', function (Blueprint $table) {
            $table->unsignedInteger('contact_request_subject_id')->after('subject')->nullable();
            $table->foreign('contact_request_subject_id')->references('id')->on('contact_requests_subjects')->onDelete('cascade')->onUpdate('cascade');
        });

        Schema::table('contact_requests', function (Blueprint $table) {
            $table->dropForeign(['subject']);
            $table->dropColumn('subject');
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
