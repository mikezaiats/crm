<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterCompaniesTableAddCompanyTypeId extends Migration
{
    public function up()
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->unsignedInteger('company_type_id')->after('company_type')->nullable();
            $table->foreign('company_type_id')->references('id')->on('company_types')->onUpdate('cascade')->onDelete('cascade');
        });

        $company_type = \App\Models\CompanyType::query()->where('key', 'other')->first();
        $company_type_id = $company_type->id;

        DB::statement("UPDATE companies INNER JOIN company_types SET companies.company_type_id = '{$company_type_id}' WHERE companies.company_type != company_types.type");
        DB::statement('UPDATE companies INNER JOIN company_types SET companies.company_type_id = company_types.id WHERE companies.company_type = company_types.type');
    }

    public function down()
    {
    }
}
