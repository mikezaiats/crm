<?php

use App\Models\OfferAccountType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('offer_account_types', function (Blueprint $table) {
            $table->string('internal_account_name')->after('account_name')->nullable();
        });

        OfferAccountType::query()->update([
            'internal_account_name' => DB::raw('account_name'),
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('offer_account_types', function (Blueprint $table) {
            $table->dropColumn('internal_account_name');
        });
    }
};
