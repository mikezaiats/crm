<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterTableContactsAddNewFeilds extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::getDoctrineSchemaManager()->getDatabasePlatform()->registerDoctrineTypeMapping('enum', 'string');

        Schema::table('contacts', function (Blueprint $table) {
            $table->removeColumn('citizenship');
            $table->removeColumn('birthdate');
            $table->removeColumn('passport_id');
            $table->removeColumn('profile_pic');
            $table->removeColumn('pref_lang');

            $table->string('first_name')->nullable()->change();
            $table->string('last_name')->nullable()->change();
            $table->removeColumn('country_id');
            $table->string('country')->nullable();

            $table->integer('rate')->nullable();
            $table->enum('contact_category', ['individual', 'broker', 'ib']);
            $table->unsignedInteger('assigned_user_id')->nullable();
            $table->foreign('assigned_user_id')->references('id')->on('users')->onDelete('set null')->onUpdate('cascade');
            $table->text('channels')->nullable();
            $table->longText('social_links')->nullable();
            $table->text('company_name')->nullable();
            $table->text('company_size')->nullable();
            $table->text('equity')->nullable();
            $table->text('website_url')->nullable();
            $table->text('capital')->nullable();
            $table->text('license_type_legal_status')->nullable();
            $table->text('gm_info')->nullable();
            $table->text('ceo_info')->nullable();
            $table->text('sales_manager_info')->nullable();
            $table->text('sales_executive_info')->nullable();
            $table->text('main_specialty')->nullable();
            $table->longText('bio')->nullable();
            $table->text('followers_count')->nullable();
            $table->text('engagement')->nullable();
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
