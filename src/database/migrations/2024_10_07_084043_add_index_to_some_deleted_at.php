<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class() extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Helper function to check if an index exists before creating it
        function addIndexIfNotExists($table, $indexName, $column)
        {
            if (!Schema::hasColumn($table, $column)) {
                return;
            }

            // Use a parameterized query to avoid any SQL injection risks
            $q = "SHOW INDEX FROM `$table` WHERE Key_name = ?";

            // Fetch the indexes, and only proceed if the index does not already exist
            if (!DB::select($q, [$indexName])) {
                Schema::table($table, function (Blueprint $table) use ($column) {
                    $table->index($column);
                });
            }
        }

        // app_classifications
        addIndexIfNotExists('app_classifications', 'app_classifications_deleted_at_index', 'deleted_at');

        // application_utm_data
        addIndexIfNotExists('application_utm_data', 'application_utm_data_deleted_at_index', 'deleted_at');

        // app_wallets
        addIndexIfNotExists('app_wallets', 'app_wallets_deleted_at_index', 'deleted_at');

        // affiliate_website_config_keys
        addIndexIfNotExists('affiliate_website_config_keys', 'affiliate_website_config_keys_deleted_at_index', 'deleted_at');

        // affiliate_website_exceptions
        addIndexIfNotExists('affiliate_website_exceptions', 'affiliate_website_exceptions_deleted_at_index', 'deleted_at');

        // affiliate_link_keywords
        addIndexIfNotExists('affiliate_link_keywords', 'affiliate_link_keywords_deleted_at_index', 'deleted_at');

        // account_types
        addIndexIfNotExists('account_types', 'account_types_deleted_at_index', 'deleted_at');

        // temporary_datas
        addIndexIfNotExists('temporary_datas', 'temporary_datas_deleted_at_index', 'deleted_at');

        // app_relation_country_assigns
        addIndexIfNotExists('app_relation_country_assigns', 'app_relation_country_assigns_deleted_at_index', 'deleted_at');

        // bank_transfer_specs
        addIndexIfNotExists('bank_transfer_specs', 'bank_transfer_specs_deleted_at_index', 'deleted_at');

        // campaign_leads
        addIndexIfNotExists('campaign_leads', 'campaign_leads_deleted_at_index', 'deleted_at');

        // comments
        addIndexIfNotExists('comments', 'comments_deleted_at_index', 'deleted_at');

        // classification_options
        addIndexIfNotExists('classification_options', 'classification_options_deleted_at_index', 'deleted_at');

        // companies
        addIndexIfNotExists('companies', 'companies_deleted_at_index', 'deleted_at');
        addIndexIfNotExists('companies', 'companies_company_name_index', 'company_name');

        // countries
        addIndexIfNotExists('countries', 'countries_deleted_at_index', 'deleted_at');

        // currencies
        addIndexIfNotExists('currencies', 'currencies_deleted_at_index', 'deleted_at');

        // email_tags
        addIndexIfNotExists('email_tags', 'email_tags_deleted_at_index', 'deleted_at');

        // faqs
        addIndexIfNotExists('faqs', 'faqs_deleted_at_index', 'deleted_at');

        // hidden_transactions
        addIndexIfNotExists('hidden_transactions', 'hidden_transactions_deleted_at_index', 'deleted_at');

        // languages
        addIndexIfNotExists('languages', 'languages_deleted_at_index', 'deleted_at');
        addIndexIfNotExists('languages', 'languages_abbreviation_index', 'abbreviation');

        // mt_groups_shared
        addIndexIfNotExists('mt_groups_shared', 'mt_groups_shared_deleted_at_index', 'deleted_at');

        // mt_group_allocations
        addIndexIfNotExists('mt_group_allocations', 'mt_group_allocations_deleted_at_index', 'deleted_at');

        // orders
        addIndexIfNotExists('orders', 'orders_deleted_at_index', 'deleted_at');

        // page_views
        addIndexIfNotExists('page_views', 'page_views_deleted_at_index', 'deleted_at');

        // promotions
        addIndexIfNotExists('promotions', 'promotions_deleted_at_index', 'deleted_at');

        // regulation_entities
        addIndexIfNotExists('regulation_entities', 'regulation_entities_deleted_at_index', 'deleted_at');

        // calls_history
        addIndexIfNotExists('calls_history', 'calls_history_client_user_id_index', 'client_user_id');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('some_deleted_at', function (Blueprint $table) {
        });
    }
};
