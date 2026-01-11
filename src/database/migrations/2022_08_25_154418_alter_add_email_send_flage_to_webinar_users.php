<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Webinar;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // set email_sent  flag to sent for previous users
        Schema::table('webinar_users', function (Blueprint $table) {
            $table->enum('email_sent', ['0','1'])->after('feedback_text')->nullable();
        });

        $old_webinars = Webinar::whereHas('webinarUsers')->where('start_time', '<', now())->get();

        foreach ($old_webinars as $old_webinar) {
            $old_users = $old_webinar->webinarUsers;

            foreach ($old_users as $old_user) {
                $old_user->update(['email_sent' => '1']);
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('webinar_users', function (Blueprint $table) {
        });
    }
};
