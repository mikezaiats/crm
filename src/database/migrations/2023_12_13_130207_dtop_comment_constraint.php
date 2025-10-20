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
        Schema::table('comments', function (Blueprint $table) {
            $table->dropUnique('comments_model_id_model_type_admin_user_id_created_at_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
