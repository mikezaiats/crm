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
        Schema::create('inactive_users', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('user_id'); // Matches the 'int unsigned' type of 'users.id'
            $table->foreign('user_id')->references('id')->on('users');
            $table->timestamp('last_activity_at')->nullable();
            $table->timestamp('disabled_at')->default(now());
            $table->string('token')->nullable();
            $table->timestamp('token_expires_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inactive_users');
    }
};
