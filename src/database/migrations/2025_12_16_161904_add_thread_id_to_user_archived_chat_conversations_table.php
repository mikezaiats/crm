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
        $this->truncateChatArchivedTables();

        Schema::table('user_archived_chat_conversations', function (Blueprint $table) {
            $table->string('thread_id')->nullable()->after('user_archived_chat_id');
            $table->index(
                ['user_archived_chat_id', 'thread_id'],
                'user_archived_chat_conversations_thread_idx'
            );
            $table->index(
                ['user_archived_chat_id', 'thread_id', 'created_at'],
                'user_archived_chat_conversations_thread_created_idx'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('user_archived_chat_conversations', 'thread_id')) {
            Schema::table('user_archived_chat_conversations', function (Blueprint $table) {
                $table->dropIndex('user_archived_chat_conversations_thread_created_idx');
                $table->dropIndex('user_archived_chat_conversations_thread_idx');
                $table->dropColumn('thread_id');
            });
        }
    }

    private function truncateChatArchivedTables(): void
    {
        DB::table('user_archived_chat_conversations')->delete();

        DB::statement(
            'ALTER TABLE user_archived_chat_conversations AUTO_INCREMENT = 1'
        );

        DB::table('user_archived_chats')->delete();

        DB::statement(
            'ALTER TABLE user_archived_chats AUTO_INCREMENT = 1'
        );
    }
};
