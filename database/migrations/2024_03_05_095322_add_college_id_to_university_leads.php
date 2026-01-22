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
        Schema::table('university_leads', function (Blueprint $table) {
            $table->unsignedBigInteger('college_id')->nullable()->after('university_id');
            $table->foreign('college_id')->references('id')->on('university_colleges');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('university_leads', function (Blueprint $table) {
        });
    }
};
