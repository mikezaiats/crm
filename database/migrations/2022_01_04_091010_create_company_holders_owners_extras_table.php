<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompanyHoldersOwnersExtrasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('company_holders_owners_extras', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('company_holders_owners_id');
            $table->foreign('company_holders_owners_id')->references('id')->on('company_holders_owners')->onDelete('cascade')->onUpdate('cascade');
            $table->string('subsidiary_name')->nullable();
            $table->unsignedInteger('province_id')->unsigned();
            $table->foreign('province_id')->references('id')->on('provinces')->onUpdate('cascade')->onDelete('cascade');
            $table->string('city');
            $table->string('equity')->nullable();
            $table->string('occupation');
            $table->string('identification');
            $table->dateTime('issue_date');
            $table->dateTime('expiry_date');
            $table->enum('extra_work_in_public_sector', ['0', '1'])->nullable();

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
        Schema::dropIfExists('company_holders_owners_extras');
    }
}
