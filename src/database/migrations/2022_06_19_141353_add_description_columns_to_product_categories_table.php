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
        if (!Schema::hasColumn('product_categories', 'body_content') && !Schema::hasColumn('product_categories', 'footer_content')) {
            Schema::table('product_categories', function (Blueprint $table) {
                $table->text('body_content')->nullable();
                $table->text('footer_content')->nullable();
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
        Schema::table('product_categories', function (Blueprint $table) {
        });
    }
};
