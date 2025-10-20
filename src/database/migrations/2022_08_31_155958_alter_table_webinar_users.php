<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\WebinarUser;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('webinar_users', function (Blueprint $table) {
            $table->string('source')->nullable()->after('email_sent');
            $table->unsignedInteger('affiliate_website_id')->nullable()->after('source');
            $table->foreign('affiliate_website_id')->references('id')->on('affiliate_websites')->cascadeOnDelete()->cascadeOnUpdate();
        });

        WebinarUser::query()->update([
            'affiliate_website_id' => 2
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('webinar_users', function (Blueprint $table) {
            $table->dropForeign(['affiliate_website_id']);
            $table->dropColumn(['affiliate_website_id', 'source']);
        });
    }
};
