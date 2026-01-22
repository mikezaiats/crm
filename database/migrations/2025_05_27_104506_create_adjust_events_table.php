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
        Schema::create('adjust_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_token')->unique()->index();
            $table->string('event_name')->unique();
            $table->boolean('is_unique')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adjust_events');
    }
};
