<?php

use App\Models\Career;
use App\Models\Department;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('careers', function (Blueprint $table) {
            $table->string('external_id')->nullable()->after('location');
            $table->string('linkedin_id')->nullable()->after('external_id');
            $table->string('status')->nullable()->after('department_id');

            $table->dropColumn('expiry_date');
            $table->string('location')->nullable()->change();
        });

        Career::where('id', '>', 0)->delete();
        Department::where('id', '>', 0)->delete();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};
