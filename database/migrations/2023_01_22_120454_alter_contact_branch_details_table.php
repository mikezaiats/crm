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
        Schema::whenTableHasColumn('contact_branch_details', 'branch_id', function (Blueprint $table) {
            $table->dropForeign('contact_branch_details_branch_id_foreign');
            $table->dropColumn('branch_id');
        });

        Schema::whenTableHasColumn('contact_branch_details', 'sub_branch_id', function (Blueprint $table) {
            $table->dropForeign('contact_branch_details_sub_branch_id_foreign');
            $table->dropColumn('sub_branch_id');
        });

        Schema::table('contact_branch_details', function (Blueprint $table) {
            $table->after('is_visible', function ($t) {
                $t->morphs('branch');
            });
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
};
