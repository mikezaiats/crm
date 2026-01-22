<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMarketReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('market_reports', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title');
            $table->enum('status', ['0', '1'])->default('1');
            $table->longText('contents')->nullable();
            $table->text('sub_contents')->nullable();
            $table->date('report_date')->nullable();
            $table->unsignedInteger('market_report_type_id');
            $table->foreign('market_report_type_id')->references('id')->on('market_report_types')->onUpdate('cascade')->onDelete('cascade');
            $table->json('websites')->nullable();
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
        Schema::dropIfExists('market_reports');
    }
}
