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
        Schema::create('dynamic_email_keys', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('title');
            $table->string('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('dynamic_email_templates', function (Blueprint $table) {
            $table->id();
            $table->string('banner_id');
            $table->string('title');
            $table->string('description');
            $table->integer('status')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('dynamic_email_contents', function (Blueprint $table) {
            $table->id();
            $table->string('subject');
            $table->longText('content')->nullable();
            $table->longText('mjml')->nullable();
            $table->foreignId('template_id')->nullable()->constrained('dynamic_email_templates')->onDelete('cascade');
            $table->foreignId('mail_key_id')->unique()->constrained('dynamic_email_keys')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('dynamic_email_tags', function (Blueprint $table) {
            $table->id();
            $table->string('tag')->unique();
            $table->string('title');
            $table->string('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('dynamic_email_key_tag', function (Blueprint $table) {
            $table->id();
            $table->foreignId('key_id')->constrained('dynamic_email_keys')->onDelete('cascade');
            $table->foreignId('tag_id')->constrained('dynamic_email_tags')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['key_id', 'tag_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dynamic_email_keys');
        Schema::dropIfExists('dynamic_email_templates');
        Schema::dropIfExists('dynamic_email_contents');
        Schema::dropIfExists('dynamic_email_tags');
        Schema::dropIfExists('dynamic_email_key_tag');
    }
};
