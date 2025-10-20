<?php

use App\Models\Application;
use App\Models\CompanyHoldersOwners;
use App\Models\CompanyOwner;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DropCompanyOwnwersTableRenameCompanyHolder extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // step 1
        // make missing column on company owners to null
        Schema::table('company_holders', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
            $table->string('name')->nullable()->change();
            $table->string('phone')->nullable()->change();
            $table->string('address')->nullable()->change();
            $table->unsignedInteger('gender_id')->index()->nullable()->change();
            $table->string('city')->nullable()->change();
            $table->string('passport_id')->nullable()->change();
            $table->string('birthrate')->nullable()->rename('birthdate')->change();
            // create new column
            $table->string('percentage_shareholding')->nullable()->after('phone');
            $table->unsignedInteger('user_id')->nullable()->after('company_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade')->onUpdate('cascade');
        });

        Schema::table('company_holders', function (Blueprint $table) {
            $table->renameColumn('birthrate', 'birthdate');
        });

        // step 2
        // renaming the table
        Schema::rename('company_holders', 'company_holders_owners');

        // step 3
        // join company owner table with company holder to find duplicated recored and update existing holder percentage and delete record on owner table to prevent
        // duplicate record when insert the record on step number 4 and 5
        CompanyHoldersOwners::join('company_owners', function ($join) {
            $join->on('company_holders_owners.name', '=', 'company_owners.shareholder_full_name')->on('company_holders_owners.company_id', '=', 'company_owners.company_id')
                ->whereNull('company_owners.deleted_at')
                ->whereNull('company_holders_owners.deleted_at');
        })->update(['company_holders_owners.percentage_shareholding' => DB::raw('company_owners.percentage_shareholding'), 'company_owners.deleted_at' => now()]);

        // step 4
        // restructure data to be inserted
        foreach (CompanyOwner::all() as $owner) {
            $data[] = [
                'name' => $owner->shareholder_full_name,
                'address' => $owner->residential_address,
                'percentage_shareholding' => $owner->percentage_shareholding,
                'company_id' => $owner->company_id,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        // step 5
        // insert missing record to company holder owner table
        CompanyHoldersOwners::insert($data);

        // step 6
        Schema::dropIfExists('company_owners');

        // step 7
        // find all users that dublicated on holder owner table and update user_id column
        User::join('company_holders_owners', function ($join) {
            $join->on('company_holders_owners.name', DB::raw("CONCAT(`users`.`first_name` , ' ' , `users`.`last_name`)"))
                ->whereNull('users.deleted_at')
                ->whereNull('company_holders_owners.deleted_at');
        })->whereHas('application', function ($a) {
            $a->whereHas('company');
        })->update(['company_holders_owners.user_id' => DB::raw('users.id')]);

        // step 8
        // edit all profile strength for corporet accounts
        $apps = Application::query()->whereHas('appType', function ($type) {
            $type->where('name', 'corporate');
        })->get();

        foreach ($apps as $app) {
            $app_strength = json_decode($app->profile_strength, true);
            if ((array_key_exists('company_owners', $app_strength) && $app_strength['company_owners'] == '1') &&
                (array_key_exists('company_holders', $app_strength) && $app_strength['company_holders'] == '1')) {
                $app_strength['company_holders'] = 1;
            } else {
                $app_strength['company_holders'] = 0;
            }

            unset($app_strength['company_owners']);
            $app->profile_strength = json_encode($app_strength);
            $app->save();
        }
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
