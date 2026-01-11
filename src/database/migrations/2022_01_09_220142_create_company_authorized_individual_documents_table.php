<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompanyAuthorizedIndividualDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('company_authorized_individual_documents', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('company_authorized_individual_id');
            $table->foreign('company_authorized_individual_id', 'company_individual_id')->references('id')->on('company_authorized_individuals')->onDelete('cascade')->onUpdate('cascade');
            $table->string('type');
            $table->string('path');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('company_authorized_individual_documents');
    }
}
