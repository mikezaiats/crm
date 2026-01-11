<?php

use App\Models\OAuthClientConfigKey;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('oauth_client_configs')) {
            Schema::create('oauth_client_configs', function (Blueprint $table) {
                $table->unsignedBigInteger('oauth_client_id');
                $table->foreignIdFor(OAuthClientConfigKey::class, 'key_id')
                    ->constrained('oauth_client_config_keys')
                    ->cascadeOnDelete();
                $table->text('value');
                $table->foreign('oauth_client_id')
                    ->references('id')
                    ->on('oauth_clients')
                    ->cascadeOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('oauth_client_configs');
    }
};
