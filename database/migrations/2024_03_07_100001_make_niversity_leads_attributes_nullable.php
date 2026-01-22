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
            $table->smallInteger('id_type')->nullable()->change();
            $table->string('id_number')->nullable()->change();
            $table->string('university_id_number')->nullable()->change();
            $table->foreignId('university_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
