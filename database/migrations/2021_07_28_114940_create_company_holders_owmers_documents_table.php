<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompanyHoldersOwmersDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('company_holders_owners_documents', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('company_holders_owners_id');
            $table->foreign('company_holders_owners_id', 'holder_document')->references('id')->on('company_holders_owners')->onDelete('cascade')->onUpdate('cascade');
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
        Schema::dropIfExists('company_holder_owner_documents');
    }
}
