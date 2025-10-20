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
        Schema::create('expo_campaign_slots', function (Blueprint $table) {
            $table->id();

            $table->foreignid('expo_campaign_id')
                ->references('id')
                ->on('expo_campaigns')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expo_campaign_slots');
    }
};
