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
        if (!Schema::hasTable('oauth_client_config_keys')) {
            Schema::create('oauth_client_config_keys', function (Blueprint $table) {
                $table->id();
                $table->string('slug')->index()->unique();
                $table->string('name');
                $table->string('group')->index();
                $table->string('type');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('oauth_client_config_keys');
    }
};
