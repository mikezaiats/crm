<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('affiliate_website_exceptions', function (Blueprint $table) {
            $table->dropForeign('aff_website_exceptions_redirect_aff_website_id_fk');
        });

        Schema::table('affiliate_website_exceptions', function (Blueprint $table) {
            $table->unsignedInteger('redirect_affiliate_website_id')->nullable()->change();
        });

        Schema::table('affiliate_website_exceptions', function (Blueprint $table) {
            $table->foreign('redirect_affiliate_website_id', 'aff_website_exceptions_redirect_aff_website_id_fk')
                ->references('id')
                ->on('affiliate_websites')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
