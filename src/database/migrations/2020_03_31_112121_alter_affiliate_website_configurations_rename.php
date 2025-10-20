<?php

use App\Models\Permission;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterAffiliateWebsiteConfigurationsRename extends Migration
{
    private $crud = ['view', 'create', 'edit', 'delete'];

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::rename('affiliate_website_configurations', 'affiliate_website_configs');

        foreach ($this->crud as $per) {
            Permission::query()->where('table', 'affiliate_website_configurations')
                ->where('name', $per.'-affiliate_website_configuration')
                ->update([
                    'table' => 'affiliate_website_configs',
                    'name' => $per.'-affiliate_website_config',
                    'permission' => $per.'-affiliate_website_config',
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
        Schema::rename('affiliate_website_configs', 'affiliate_website_configurations');

        foreach ($this->crud as $per) {
            Permission::query()->where('table', 'affiliate_website_configurations')
                ->where('name', $per.'-affiliate_website_configuration')
                ->update([
                    'table' => 'affiliate_website_config',
                    'name' => $per.'-affiliate_website_config',
                    'permission' => $per.'-affiliate_website_config',
                ]);
        }
    }
}
