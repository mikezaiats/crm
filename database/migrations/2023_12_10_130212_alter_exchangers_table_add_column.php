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
        Schema::table('exchangers', function (Blueprint $table) {
            $table->string('contact_details')->nullable()->after('alias');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
