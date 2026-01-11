<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompanyExtrasTable extends Migration
{
    public function up()
    {
        Schema::create('company_extras', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('company_id');
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedInteger('company_sector_id');
            $table->foreign('company_sector_id')->references('id')->on('business_sectors')->onDelete('cascade')->onUpdate('cascade');
            $table->string('company_trade_name');
            $table->enum('is_parent', ['0', '1']);
            $table->unsignedInteger('nationality_id');
            $table->foreign('nationality_id')->references('id')->on('countries')->onDelete('cascade')->onUpdate('cascade');

            // if national_id is JO
            $table->string('company_national_number')->nullable();

            // if national_id not JO
            // country of origin is country_id in countries table
            $table->string('registration_authority')->nullable();

            //if national_id is not american
            $table->string('parent_registration_number')->nullable();
            $table->dateTime('parent_registration_date')->nullable();
            $table->enum('is_operating_subsidiary', ['0', '1'])->nullable();

            $table->string('registration_number');
            $table->dateTime('registration_date');

            // physical address
            // registered address in companies table
            $table->string('main_operation_address');
            // if the company is subsidiary
            $table->string('parent_address')->nullable();

            //Mail address
            $table->string('mail_box')->nullable();
            $table->string('mail_city');
            $table->string('postal_code');
            $table->string('company_email');
            $table->string('website');
            // in companies table as business_phone
            $table->string('company_mobile');
            $table->string('company_telephone');
            $table->string('company_fax')->nullable();

            // Details
            $table->string('profession_license_number')->nullable();
            $table->dateTime('profession_license_issue_date')->nullable();
            $table->dateTime('profession_license_expiry_date')->nullable();
            $table->string('capital');
            $table->text('company_objectives');
            $table->enum('list_in_stock_market', ['0', '1']);
            $table->string('stock_market_name')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down()
    {
        Schema::dropIfExists('company_extras');
    }
}
