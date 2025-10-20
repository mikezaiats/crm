<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('user_extras', function (Blueprint $table) {
            $table->unsignedInteger('country_of_tax_residence')->nullable()->after('public_sector_confirm');
            $table->foreign('country_of_tax_residence')->references('id')->on('countries')->onUpdate('cascade')->onDelete('cascade');

            $table->after('country_of_tax_residence', function (Blueprint $table) {
                $table->string('ssn_tin_number')->nullable();
                $table->boolean('info_declaration')->default(0);
                $table->boolean('contact_consent')->default(0);
                $table->string('no_ssn_tin_reason')->nullable();
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_extras', function (Blueprint $table) {
        });
    }
};
