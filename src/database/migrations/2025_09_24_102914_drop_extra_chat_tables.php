<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // drop none_registered_clients_tickets
        Schema::dropIfExists('none_registered_clients_tickets');

        // drop archived_chats
        Schema::dropIfExists('archived_chats');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
