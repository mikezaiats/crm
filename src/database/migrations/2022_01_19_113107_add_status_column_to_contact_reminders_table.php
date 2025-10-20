<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusColumnToContactRemindersTable extends Migration
{
    public function up()
    {
        Schema::table('contact_reminders', function (Blueprint $table) {
            $table->enum('status', ['-1', '0', '1'])->default('1');
        });
    }

    public function down()
    {
        Schema::table('contact_reminders', function (Blueprint $table) {
            Schema::dropColumns('contact_reminders', ['status']);
        });
    }
}
