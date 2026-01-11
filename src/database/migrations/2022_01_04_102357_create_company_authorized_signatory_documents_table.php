<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompanyAuthorizedSignatoryDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('company_authorized_signatory_documents', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('company_authorized_signatory_id');
            $table->foreign('company_authorized_signatory_id', 'company_signatory_id')->references('id')->on('company_authorized_signatories')->onDelete('cascade')->onUpdate('cascade');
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
        Schema::dropIfExists('company_authorized_signatory_documents');
    }
}
