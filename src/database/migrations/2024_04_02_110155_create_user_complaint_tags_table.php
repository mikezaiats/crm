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
        Schema::create('user_complaint_tags', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('complaint_tag_id');
            $table->foreign('complaint_tag_id')->on('complaint_tags')->references('id')->onDelete('cascade')->onUpdate('cascade');
            $table->unsignedInteger('complaint_id');
            $table->foreign('complaint_id')->on('complaints')->references('id')->onDelete('cascade')->onUpdate('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_complaint_tags');
    }
};
