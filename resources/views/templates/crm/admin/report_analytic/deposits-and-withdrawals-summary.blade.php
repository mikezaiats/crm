@extends('templates.crm.layout')
@section('content')
    @php
        $translations = [
            'showAllData' => __('content.show_all_data'),
            'search' => __('content.search'),
            'country' => __('content.country'),
            'entity' => __('content.entity'),
            'from' => __('content.from'),
            'to' => __('content.to'),
            'search' => __('content.search'),
            'reset' => __('content.reset'),
            'loading' => __('content.loading'),
            'netDeposits' => __('content.net_deposits_dashboard'),
            'totalWithdrawals' => __('content.total_withdrawals'),
            'totalDeposits' => __('content.total_deposits'),
            'depositsWithdrawalsMonthly' => __('content.deposits_withdrawals_monthly'),
            'depositsWithdrawals' => __('content.deposits_and_withdrawals'),
            'netDepositsPerEntityMonthly' => __('content.net_deposits_per_entity_monthly'),
            'netDepositsPerEntity' => __('content.net_deposits_per_entity'),
            'netDepositsPerMonth' => __('content.net_deposits_per_month'),
            'accountManagers' => __('content.account_managers'),
            'usersList' => __('content.users_list'),
            'depositsVsWithdrawalsPerClient' => __('content.deposits_vs_withdrawals_per_client'),
            'depositsVsWithdrawalsPerAccountManager' => __('content.deposits_vs_withdrawals_per_account_manager'),
        ];

        $access_sales_summary = auth()->user()->can('view-sales_deposit_withdrawal_report')
            ? route('sales-deposit-withdrawal-report.index')
            : '';
        $access_clients_summary = auth()->user()->can('view-clients_deposit_withdrawal_report')
            ? route('client-deposit-withdrawal-report.index')
            : '';
    @endphp

    <deposits-withdrawals-dashboard :account-managers='@json($accountManagers)'
        :countries='@json($countries)' :regulation-entities='@json($regulationEntities)'
        :translations='@json($translations)' :access-sales-summary='@json($access_sales_summary)'
        :access-clients-summary='@json($access_clients_summary)'>
    </deposits-withdrawals-dashboard>
@endsection
