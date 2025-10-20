<?php

use App\Models\Permission;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('offer_logs');
        Permission::where('table', 'offer_logs')->delete();

        Schema::dropIfExists('offer_product_section_custom_details_logs');
        Permission::where('table', 'offer_product_section_custom_details_logs')->delete();

        Schema::dropIfExists('offer_user_product_section_default_details');
        Permission::where('table', 'offer_user_product_section_default_details')->delete();

        Schema::dropIfExists('offer_product_section_custom_details');
        Permission::where('table', 'offer_product_section_custom_details')->delete();

        Schema::dropIfExists('offer_product_section_default_details');
        Permission::where('table', 'offer_product_section_default_details')->delete();

        Schema::dropIfExists('offer_product_affiliate_websites');
        Permission::where('table', 'offer_product_affiliate_websites')->delete();

        Schema::dropIfExists('offer_user_account_types');
        Permission::where('table', 'offer_user_account_types')->delete();

        Schema::dropIfExists('offer_user_sections');
        Permission::where('table', 'offer_user_sections')->delete();

        Schema::dropIfExists('offer_sections');
        Permission::where('table', 'offer_sections')->delete();

        Schema::dropIfExists('offer_products');
        Permission::where('table', 'offer_products')->delete();

        Schema::table('ib_offers', function (Blueprint $table) {
            $table->dropForeign('ib_offers_offer_id_foreign');
            $table->dropColumn('offer_id');
        });

        Schema::dropIfExists('offers');
        Permission::where('table', 'offers')->delete();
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
