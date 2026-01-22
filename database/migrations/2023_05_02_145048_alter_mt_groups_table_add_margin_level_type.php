<?php

use App\Models\MtGroup;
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
        Schema::table('mt_groups', function (Blueprint $table) {
            $table->enum('margin_level_type', ['percentage','fixed'])->after('margin_level')->nullable();
        });

        MtGroup::query()->whereNotNull('margin_level')->update(['margin_level_type' => 'percentage']);

        MtGroup::query()->where('name', 'real\SVG\RetIB\ECN-Stop')->update(['margin_level_type' => 'fixed','margin_level' => '900']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('mt_groups', function (Blueprint $table) {
            $table->dropColumn('margin_level_type');
        });
    }
};
