<?php

use Illuminate\Support\Facades\Schema;
use App\Models\AffiliateWebsiteException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('affiliate_website_exceptions', function (Blueprint $table) {
            $table->enum('source', array_keys(AffiliateWebsiteException::$sources))->after('redirect_affiliate_website_id')->default('all');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('affiliate_website_exceptions', function (Blueprint $table) {
        });
    }
};
