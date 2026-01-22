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
        Schema::create('mt_campaign_participants', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('mt_account_id');
            $table->foreign('mt_account_id')->references('id')->on('mt_accounts')->onUpdate('cascade')->onDelete('cascade');
            $table->string('campaign_name');
            $table->date('achievement_date');
            $table->boolean('is_winner')->default(false);
            $table->string('type')->nullable();
            $table->decimal('traded_lots')->default(0);
            $table->text('details')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mt_campaign_participants');
    }
};
