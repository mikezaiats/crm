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
        Schema::table('affiliate_website_configs', function (Blueprint $table) {
            $affiliate_website_configs = Schema::getConnection()->getDoctrineSchemaManager();
            $doctrineTable = $affiliate_website_configs->introspectTable('affiliate_website_configs');
            if (!$doctrineTable->hasIndex('key')) {
                $table->index('key');
            }
        });

        Schema::table('affiliate_website_translatable_configs', function (Blueprint $table) {
            $affiliate_website_translatable_configs = Schema::getConnection()->getDoctrineSchemaManager();
            $doctrineTable = $affiliate_website_translatable_configs->introspectTable('affiliate_website_translatable_configs');
            if (!$doctrineTable->hasIndex('key')) {
                $table->index('key');
            }
        });

        Schema::table('affiliate_website_config_keys', function (Blueprint $table) {
            $affiliate_website_config_keys = Schema::getConnection()->getDoctrineSchemaManager();
            $doctrineTable = $affiliate_website_config_keys->introspectTable('affiliate_website_config_keys');
            if (!$doctrineTable->hasIndex('slug')) {
                $table->index('slug');
            }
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
