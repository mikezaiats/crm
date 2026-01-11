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
        Schema::create('contact_branch_details', function (Blueprint $table) {
            $table->integer('id')->unsigned()->autoIncrement();
            $table->string('key');
            $table->string('value');
            $table->boolean('is_visible')->default(1);
            $table->integer('branch_id')->unsigned();
            $table->integer('sub_branch_id')->unsigned()->nullable();
            $table->foreign('branch_id')->references('id')->on('branches')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('sub_branch_id')->references('id')->on('sub_branches')->cascadeOnUpdate()->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('contact_us_branches');
    }
};
