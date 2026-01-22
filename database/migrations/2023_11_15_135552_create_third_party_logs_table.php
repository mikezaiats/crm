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
        if (!Schema::connection('auditing')->hasTable('third_party_logs')) {
            Schema::connection('auditing')->create('third_party_logs', function (Blueprint $table) {
                $table->id();
                $table->integer('oauth_client_id')->index();
                $table->string('request_id')->index();
                $table->string('method')->index();
                $table->string('url');
                $table->string('ip_address')->index();
                $table->json('request_body')->nullable();
                $table->json('request_headers')->nullable();
                $table->json('response')->nullable();
                $table->integer('response_code')->nullable();
                $table->softDeletes();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection('auditing')->dropIfExists('third_party_logs');
    }
};
