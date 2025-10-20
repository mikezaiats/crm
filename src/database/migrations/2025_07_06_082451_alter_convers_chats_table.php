<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('convers_chats');
        Schema::dropIfExists('convers_chat_conversations');

        // Create conversations table first
        Schema::create('convers_chat_conversations', function (Blueprint $table) {
            $table->increments('id'); // Primary key
            $table->string('cid');
            $table->string('uid')->nullable();
            $table->string('email')->nullable();
            $table->string('name')->nullable();
            $table->string('phone')->nullable();
            $table->string('url')->nullable();
            $table->string('typ')->nullable();
            $table->string('bot')->nullable();
            $table->unsignedInteger('client_app_id')->nullable();
            $table->foreign('client_app_id')
                ->references('id')
                ->on('applications')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->timestamps();
        });

        // Now create the chats table
        Schema::create('convers_chats', function (Blueprint $table) {
            $table->increments('id'); // Primary key
            $table->string('mid');
            $table->string('sender')->nullable();
            $table->unsignedInteger('convers_chat_conversation_id')->nullable();
            $table->foreign('convers_chat_conversation_id')
                ->references('id')
                ->on('convers_chat_conversations')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->binary('msg')->nullable();
            $table->unsignedBigInteger('aid')->nullable();
            $table->string('agent')->nullable();
            $table->string('agentemail')->nullable();

            $table->unsignedInteger('convers_account_id')->nullable();
            $table->foreign('convers_account_id')
                ->references('id')
                ->on('convers_accounts')
                ->onUpdate('cascade')
                ->onDelete('cascade');

            $table->timestamp('dt')->nullable();
            $table->timestamps();
        });

        DB::statement('ALTER TABLE convers_chats MODIFY msg TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
