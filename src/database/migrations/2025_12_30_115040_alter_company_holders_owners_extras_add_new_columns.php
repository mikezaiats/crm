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
        Schema::table('company_holders_owners_extras', function (Blueprint $table) {
            $table->string('name_as_per_id')->after('political_position')->nullable();
            $table->string('residence_address')->after('name_as_per_id')->nullable();
            $table->string('apartment')->after('residence_address')->nullable();
            $table->string('street')->after('apartment')->nullable();
            $table->string('town')->after('street')->nullable();
            $table->string('country')->after('town')->nullable();
            $table->string('signature')->after('country')->nullable();
            $table->date('date')->after('signature')->nullable();
            $table->enum('address_confirm', ['0','1'])->after('date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_holders_owners_extras', function (Blueprint $table) {
            $table->dropColumn([
                'name_as_per_id',
                'residence_address',
                'apartment',
                'street',
                'town',
                'country',
                'signature',
                'date',
                'address_confirm',
            ]);
        });
    }
};
