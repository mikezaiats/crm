<?php

use App\Models\InstrumentCategory;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('instrument_category_tiers', function (Blueprint $table) {
            $table->id();

            $table->foreignIdFor(InstrumentCategory::class)
                ->constrained()
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->float('volume_from');
            $table->float('volume_to');
            $table->integer('max_leverage');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instrument_category_tiers');
    }
};
