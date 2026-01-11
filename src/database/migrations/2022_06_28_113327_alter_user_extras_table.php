<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumns('user_extras', ['interests', 'religion', 'experience_level'])) {
            Schema::table('user_extras', function (Blueprint $table) {
                $table->after('citizenship_confirmed_at', function (Blueprint $table) {
                    $table->json('interests')->nullable();
                    $table->enum('religion', ['islamic', 'jesus', 'other'])->nullable();
                    $table->enum('experience_level', ['no', 'beginner', 'intermediate', 'expert'])->nullable();
                });
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumns('user_extras', ['interests', 'religion', 'experience_level'])) {
            Schema::table('user_extras', function (Blueprint $table) {
                $table->dropColumn(['interests', 'religion', 'experience_level']);
            });
        }
    }
};
