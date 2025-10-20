<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMicroPermissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('micro_permissions', function (Blueprint $table) {
            $table->unsignedInteger('id')->autoIncrement();
            $table->string('slug');
            $table->string('name');
            $table->integer('permission_category_id')->unsigned();

            $table->foreign('permission_category_id')->on('permission_categories')->references('id')->cascadeOnDelete()->cascadeOnUpdate();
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
        Schema::dropIfExists('micro_permissions');
    }
}
