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
        Schema::connection(config('activitylog.database_connection'))->create('dynamic_email_logs', function (Blueprint $table) {
            $table->id();
            $table->integer('key_id')->nullable()->index();
            $table->integer('user_id')->nullable()->index();
            $table->string('user_email')->nullable()->index();

            $table->string('subject')->nullable();
            $table->longText('content')->nullable();
            $table->json('attachments')->nullable();
            $table->string('track_token')->nullable()->unique();

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::connection(config('activitylog.database_connection'))->create('dynamic_email_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('email_log_id')->constrained('dynamic_email_logs')->onDelete('cascade');
            $table->enum('status', ['delivered', 'failed', 'opened'])->nullable()->index();
            $table->longText('error')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::connection(config('activitylog.database_connection'))->dropIfExists('dynamic_email_logs');
        Schema::connection(config('activitylog.database_connection'))->dropIfExists('dynamic_email_activity_logs');
    }
};
