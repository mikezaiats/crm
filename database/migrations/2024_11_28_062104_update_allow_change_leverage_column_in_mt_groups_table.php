<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use App\Enums\MtGroupAllowLeverageOptions;
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('mt_groups', function (Blueprint $table) {
            // change the column type from enum to tinyint
            $table->smallInteger('allow_change_leverage')
                ->default(MtGroupAllowLeverageOptions::NO->value)
                ->change();
        });

        DB::table('mt_groups')
            ->where('allow_change_leverage', 2)
            ->update(['allow_change_leverage' => MtGroupAllowLeverageOptions::NO->value]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
