<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddMtGroupSpecsIdForignToOfferUserProductSectionDefaultDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('offer_user_product_section_default_details', function (Blueprint $table) {
            DB::statement('SET FOREIGN_KEY_CHECKS = 0');
            $table->dropForeign('offer_user_default_account_type_foreign');
            DB::statement('SET FOREIGN_KEY_CHECKS = 1');

            $table->foreign('offer_account_type_id', 'fk_offer_user_product_section_default_type_id')
                ->references('id')
                ->on('mt_group_specs')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('offer_user_product_section_default_details', function (Blueprint $table) {
        });
    }
}
