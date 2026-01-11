<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMissingFeildsToUserJscs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_jscs', function (Blueprint $table) {
            $table->unsignedInteger('marital_statuse_id')->nullable()->after('arabic_name');
            $table->foreign('marital_statuse_id')->references('id')->on('marital_statuses')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('professionalism_id')->nullable()->after('marital_statuse_id');
            $table->foreign('professionalism_id')->references('id')->on('professionalisms')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('academic_qualification_id')->nullable()->after('professionalism_id');
            $table->foreign('academic_qualification_id')->references('id')->on('academic_qualifications')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('occupation_id')->nullable()->after('academic_qualification_id');
            $table->foreign('occupation_id')->references('id')->on('occupations')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('business_sector_id')->nullable()->after('occupation_id');
            $table->foreign('business_sector_id')->references('id')->on('business_sectors')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('educational_level_id')->nullable()->after('business_sector_id');
            $table->foreign('educational_level_id')->nullable()->references('id')->on('educational_levels')->onUpdate('cascade')->onDelete('cascade');

            $table->unsignedInteger('educational_major_id')->nullable()->after('arabic_name');
            $table->foreign('educational_major_id')->references('id')->on('educational_majors')->onUpdate('cascade')->onDelete('cascade');

            $table->string('residency_number')->nullable()->after('professionalism_id');
            $table->string('document_number')->nullable()->after('residency_number');
            $table->string('mother_name')->nullable()->after('arabic_name');
            $table->string('institution_name')->nullable()->after('business_sector_id');
            $table->string('business_nature')->nullable()->after('institution_name');
            $table->string('business_address')->nullable()->after('business_nature');
            $table->string('employment_source_of_fund')->nullable()->after('business_address');
            $table->enum('eligible_to_have_citizenship', ['0', '1'])->default('0')->nullable()->after('employment_source_of_fund');
            $table->string('other_nationalities')->nullable()->after('eligible_to_have_citizenship');
            $table->string('stayed_in_usa')->nullable()->after('other_nationalities');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('user_jscs', function (Blueprint $table) {
        });
    }
}
