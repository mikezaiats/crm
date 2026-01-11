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
        Schema::table('user_archived_chats', function (Blueprint $table) {
            $table->unsignedInteger('application_id')->nullable()->change();
            $table->dropColumn('room_id');
            $table->string('chat_id')->after('id');
            $table->string('name')->after('application_id')->nullable();
            $table->string('email')->after('name')->nullable();
            $table->string('ip_address')->after('email')->nullable();
        });

        Schema::table('user_archived_chat_conversations', function (Blueprint $table) {
            $table->unsignedInteger('user_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
