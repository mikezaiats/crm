<?php

use App\Models\UserExtra;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterUserJscsAcademicQualificationToText extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //create new column for academic qualification
        Schema::table('user_jscs', function (Blueprint $table) {
            $table->string('academic_qualification')->nullable()->after('academic_qualification_id');
        });

        //convert academic qualification id to text
        $users = UserExtra::all();
        //delete if after migration
        $qualifications = DB::table('academic_qualifications')->pluck('name', 'id');
        foreach ($users as $user) {
            if ($user->academic_qualification_id != null) {
                $user->academic_qualification = $qualifications[$user->academic_qualification_id];
                $user->save();
            }
        }

        //delete academic_qualification_id column
        Schema::table('user_jscs', function (Blueprint $table) {
            $table->dropForeign(['academic_qualification_id']);
            $table->dropColumn('academic_qualification_id');
        });

        //delete academic qualification table
        Schema::dropIfExists('academic_qualifications');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
