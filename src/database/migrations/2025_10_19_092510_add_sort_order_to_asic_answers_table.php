<?php

use App\Models\AsicAnswer;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('asic_answers', function (Blueprint $table) {
            $table->integer('sort_order')->after('asic_answer')->nullable();
        });

        $answers = AsicAnswer::query()
            ->orderBy('asic_question_id')
            ->get()
            ->groupBy('asic_question_id');

        foreach ($answers as $questionId => $group) {
            $sortOrder = 1;
            foreach ($group as $answer) {
                $answer->sort_order = $sortOrder++;

                if (empty($answer->created_at)) {
                    $answer->created_at = $answer->updated_at ?? now();
                }

                if (empty($answer->updated_at)) {
                    $answer->updated_at = now();
                }

                $answer->save();
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asic_answers', function (Blueprint $table) {
        });
    }
};
