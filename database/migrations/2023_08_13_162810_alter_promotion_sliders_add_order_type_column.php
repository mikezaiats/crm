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
        Schema::table('promotion_sliders', function (Blueprint $table) {
            $table->unsignedInteger('order_type_id')->nullable()->after('app_types');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('promotion_sliders', function (Blueprint $table) {
            $table->dropColumn('order_type_id');
        });
    }
};
