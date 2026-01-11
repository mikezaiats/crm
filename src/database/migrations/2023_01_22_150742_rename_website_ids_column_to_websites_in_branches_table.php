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
        Schema::whenTableHasColumn('branches', 'website_ids', function (Blueprint $table) {
            $table->renameColumn('website_ids', 'websites');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::whenTableHasColumn('branches', 'websites', function (Blueprint $table) {
            $table->renameColumn('websites', 'website_ids');
        });
    }
};
