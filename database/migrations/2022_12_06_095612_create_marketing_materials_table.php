<?php

use App\Models\MaterialCategory;
use App\Models\MaterialDimension;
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
        Schema::create('marketing_materials', function (Blueprint $table) {
            $table->id();
            $table->string('file');
            $table->foreignIdFor(MaterialCategory::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate('cascade');
            $table->foreignIdFor(MaterialDimension::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('marketing_materials');
    }
};
