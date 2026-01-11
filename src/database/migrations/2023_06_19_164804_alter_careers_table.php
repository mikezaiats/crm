<?php

use App\Models\Career;
use App\Models\Department;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up()
    {
        Schema::table('careers', function (Blueprint $table) {
            $table->unsignedBigInteger('department_id')->nullable()->after('department');
            $table->foreign('department_id')->references('id')->on('departments');
        });

        // Map department names to their corresponding IDs
        $departments = [
            'it' => 'Information Technologies Department',
            'hr' => 'Human Resources Department',
            'op' => 'Operations Department',
            'mk' => 'Marketing Department',
            'cs' => 'Customer Services Department',
            'sl' => 'Sales Department',
            'af' => 'Accounting And Finance Department',
            'pu' => 'Payments Unit',
            'lg' => 'Legal Department',
            'au' => 'Internal Audit Department',
            'ed' => 'Education Department',
            'cd' => 'Compliance Department',
        ];
        $careers = Career::all();

        foreach ($careers as $career) {
            $departmentName = $career->department;

            if (isset($departments[$departmentName])) {
                $departmentId = Department::where('name', $departments[$departmentName])->value('id');
                $career->department_id = $departmentId;
                $career->save();
            }
        }

        // Drop the 'department' column
        Schema::table('careers', function (Blueprint $table) {
            $table->dropColumn('department');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('careers', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn('department_id');
            $table->string('department')->nullable();
        });
    }
};
