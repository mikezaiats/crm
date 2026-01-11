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
        Schema::table('email_tag_sub_types', function (Blueprint $table) {
            // sub_type_id -> sub_type_model_id
            $table->renameColumn('sub_type_id', 'model_id');
            $table->renameColumn('sub_type_model', 'model_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
