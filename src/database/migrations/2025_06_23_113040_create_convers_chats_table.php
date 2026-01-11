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
        Schema::create('convers_chats', function (Blueprint $table) {
            $table->increments('id'); // Primary key
            $table->string('cid')->index(); // Conversation ID
            $table->string('uid')->nullable(); // User ID
            $table->string('mid')->unique(); // Message ID (unique)
            $table->string('email')->nullable(); // Client email
            $table->string('name')->nullable(); // Client name (if available)
            $table->string('phone')->nullable(); // Client phone number
            $table->string('url')->nullable(); // URL to open conversation
            $table->unsignedBigInteger('aid')->nullable(); // Agent ID
            $table->string('agent')->nullable(); // Agent name
            $table->string('agentemail')->nullable(); // Agent email
            $table->binary('msg')->nullable(); // Message content
            $table->string('sender')->nullable();
            $table->string('typ')->nullable();
            $table->string('bot')->nullable(); // Channel name (e.g. WhatsApp, Web, etc.)

            $table->unsignedInteger('convers_account_id')->nullable();
            $table->foreign('convers_account_id')
                ->references('id')
                ->on('convers_accounts')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->unsignedInteger('client_app_id')->nullable();
            $table->foreign('client_app_id')
                ->references('id')
                ->on('applications')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->timestamp('dt')->nullable(); // Message timestamp
            $table->timestamps(); // created_at / updated_at
        });

        DB::statement('ALTER TABLE convers_chats MODIFY msg TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('convers_chats');
    }
};
