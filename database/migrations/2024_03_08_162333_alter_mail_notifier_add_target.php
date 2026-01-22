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
        // mail_notifiers
        Schema::table('mail_notifiers', function (Blueprint $table) {
            $table->unsignedSmallInteger('sent')->default(0)->nullable()->after('filters');
            $table->unsignedSmallInteger('target')->default(0)->nullable()->after('filters');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
