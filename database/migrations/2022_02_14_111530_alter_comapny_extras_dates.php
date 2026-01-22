<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterComapnyExtrasDates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('company_extras', function (Blueprint $table) {
            $table->date('parent_registration_date')->change()->nullable();
            $table->date('registration_date')->change()->nullable();
            $table->date('profession_license_issue_date')->change();
            $table->date('profession_license_expiry_date')->change();
            $table->string('company_trade_name')->nullable()->change();
            $table->unsignedInteger('company_sector_id')->nullable()->change();
            $table->string('registration_number')->nullable()->change();
            $table->string('main_operation_address')->nullable()->change();
            $table->string('mail_city')->nullable()->change();
            $table->string('postal_code')->nullable()->change();
            $table->string('company_email')->nullable()->change();
            $table->string('website')->nullable()->change();
            $table->string('company_mobile')->nullable()->change();
            $table->string('company_telephone')->nullable()->change();
            $table->string('capital')->nullable()->change();
            $table->dropColumn('list_in_stock_market');
            $table->text('company_objectives')->nullable()->change();
        });
        Schema::table('company_extras', function (Blueprint $table) {
            $table->enum('list_in_stock_market', ['0', '1'])->default('0')->nullable();
        });

        Schema::table('company_holders_owners_extras', function (Blueprint $table) {
            $table->enum('not_politically_exposed', ['0', '1'])->after('extra_work_in_public_sector')->default('0');
            $table->date('issue_date')->change();
            $table->date('expiry_date')->change();
        });

        Schema::table('company_authorized_signatories', function (Blueprint $table) {
            $table->date('issue_date')->change();
            $table->date('expiry_date')->change();
        });

        Schema::table('company_managers', function (Blueprint $table) {
            $table->date('issue_date')->change();
            $table->date('expiry_date')->change();
        });

        Schema::table('company_authorized_individuals', function (Blueprint $table) {
            $table->date('issue_date')->change();
            $table->date('expiry_date')->change();
        });

        Schema::table('user_extras', function (Blueprint $table) {
            $table->enum('receive_calls', ['0', '1'])->nullable()->after('political_position');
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
}
