<?php

use App\Models\Faq;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterFaqsAddSlugFeaturedFaqCategoryId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('faqs', function (Blueprint $table) {
            $table->unsignedInteger('faq_category_id')->after('answer')->nullable();
            $table->foreign('faq_category_id')->references('id')->on('faq_categories')->onUpdate('cascade')->onDelete('cascade');
            $table->string('slug')->after('faq_category_id');
            $table->enum('featured', ['0', '1'])->default('0')->after('slug');
        });

        $existing_faqs = Faq::all();
        foreach ($existing_faqs as $faq) {
            Faq::query()->where('id', $faq->id)->update([
                'slug' => str_slug($faq->question, '-'),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('faqs', function (Blueprint $table) {
        });
    }
}
