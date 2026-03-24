<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('user_extras', function (Blueprint $table) {
            $table->timestamp('score_docs_signed_at')->nullable()->after('age_risk_acknowledged_at');
            $table->boolean('show_knowledge_score')->default(false)->after('score_docs_signed_at');
            $table->boolean('show_marginal_pass')->default(false)->after('show_knowledge_score');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_extras', function (Blueprint $table) {
            $table->dropColumn('show_knowledge_score');
            $table->dropColumn('show_marginal_pass');
            $table->dropColumn('score_docs_signed_at');
        });
    }
};
