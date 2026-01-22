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
        if (!Schema::hasColumn('marketing_materials', 'deleted_at')) {
            Schema::table('marketing_materials', function (Blueprint $table) {
                $table->softDeletes();
            });
        }
        if (!Schema::hasColumn('material_dimensions', 'deleted_at')) {
            Schema::table('material_dimensions', function (Blueprint $table) {
                $table->softDeletes();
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
        if (Schema::hasColumn('marketing_materials', 'deleted_at')) {
            Schema::table('marketing_materials', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
        if (Schema::hasColumn('material_dimensions', 'deleted_at')) {
            Schema::table('material_dimensions', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
};
