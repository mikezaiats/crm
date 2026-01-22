<?php

use App\Models\SourceOfFundQuestion;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAffiliateWebsiteIdToSourceOfFundAnswersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('source_of_fund_questions', function (Blueprint $table) {
            $table->unsignedInteger('affiliate_website_id')->after('name')->nullable();
            $table->foreign('affiliate_website_id')->references('id')->on('affiliate_websites')->onUpdate('cascade')->onDelete('cascade');
        });

        SourceOfFundQuestion::query()->whereNull('affiliate_website_id')->update(['affiliate_website_id' => '2']);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('source_of_fund_answers', function (Blueprint $table) {
        });
    }
}
