<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\AsicQuestion;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('asic_questions', function (Blueprint $table) {
            $table->integer('sort_order')->after('is_numeric')->nullable();
        });

        $types = AsicQuestion::$questionTypes;

        foreach ($types as $typeId => $typeName) {
            $questions = AsicQuestion::where('type', $typeId)->orderBy('id')->get();

            foreach ($questions as $index => $question) {
                $question->sort_order = $index + 1;

                if (empty($question->created_at)) {
                    $question->created_at = $question->updated_at ?? now();
                }

                if (empty($question->updated_at)) {
                    $question->updated_at = now();
                }

                $question->save();
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asic_questions', function (Blueprint $table) {
            $table->dropColumn('sort_order');
        });
    }
};
