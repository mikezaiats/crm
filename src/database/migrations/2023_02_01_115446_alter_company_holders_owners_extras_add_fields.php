<?php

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
        Schema::table('company_holders_owners_extras', function (Blueprint $table) {
            $table->enum('trading_on_behalf', ['0','1'])->nullable()->after('not_politically_exposed');
            $table->string('real_beneficiary_name')->nullable()->after('trading_on_behalf');

            $table->enum('politically_person', ['0','1'])->nullable()->after('real_beneficiary_name');
            $table->string('political_position')->nullable()->after('politically_person');

            $table->timestamp('citizenship_confirmed_at')->after('political_position')->nullable();
        });

        Schema::table('user_extras', function (Blueprint $table) {
            $table->enum('work_in_public_sector', ['0','1'])->nullable()->after('serial_number');
            $table->string('public_sector_position')->nullable()->after('work_in_public_sector');
            $table->timestamp('public_sector_confirm')->nullable()->after('public_sector_position');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
};
