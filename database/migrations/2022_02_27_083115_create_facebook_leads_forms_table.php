<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFacebookLeadsFormsTable extends Migration
{
    public function up()
    {
        Schema::create('facebook_leads_forms', function (Blueprint $table) {
            $table->unsignedBigInteger('form_id');
            $table->string('name');
            $table->string('leads_count')->default(0);
            $table->string('previous_leads_count')->default(0);
            $table->boolean('status')->default(true);
            $table->primary('form_id');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('facebook_leads_forms');
    }
}
