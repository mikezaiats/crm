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
        Schema::create('manaf_activity_logs', function (Blueprint $table) {
            $table->id(); // Adds an auto-incrementing id column as primary key
            $table->string('model_type')->index(); // Adds an index to model_type
            $table->unsignedBigInteger('model_id');
            $table->index(['model_type', 'model_id']); // Composite index for model_type and model_id
            $table->string('action')->index(); // Adds an index to action
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manaf_activity_logs');
    }
};
