<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up()
    {
        Schema::connection('auditing')->create('cron_job_logs', function (Blueprint $table) {
            $table->id();
            $table->string('command');
            $table->json('payload')->nullable();
            $table->dateTime('execution_time')->default(now());
            $table->enum('status', ['completed', 'failed'])->default('failed');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::connection('auditing')->dropIfExists('cron_job_logs');
    }
};
