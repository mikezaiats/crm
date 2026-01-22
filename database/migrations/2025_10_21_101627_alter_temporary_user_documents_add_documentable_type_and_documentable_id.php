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
        Schema::table('temporary_user_documents', function (Blueprint $table) {
            $table->after('document_type_id', function ($table) {
                $table->morphs('documentable');
            });
        });

        $records = DB::table('temporary_user_documents')->get();

        foreach ($records as $record) {
            DB::table('temporary_user_documents')
                ->where('id', $record->id)
                ->update([
                    'documentable_id' => $record->user_id,
                    'documentable_type' => 'App\\Models\\User',
                ]);
        }

        Schema::table('temporary_user_documents', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('temporary_user_documents', function (Blueprint $table) {
            $table->dropIndex(['documentable_id', 'documentable_type']);
            $table->dropColumn(['documentable_id', 'documentable_type']);
        });
    }
};
