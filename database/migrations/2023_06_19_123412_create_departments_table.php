<?php

use App\Models\Department;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
            $table->softDeletes();
        });

        $departments = [
            'Information Technologies Department',
            'Human Resources Department',
            'Operations Department',
            'Marketing Department',
            'Customer Services Department',
            'Sales Department',
            'Accounting And Finance Department',
            'Payments Unit',
            'Legal Department',
            'Internal Audit Department',
            'Education Department',
            'Compliance Department',
        ];

        foreach ($departments as $name) {
            Department::create([
                'name' => $name,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('departments');
    }
};
