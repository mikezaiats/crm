@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                @include('templates.crm.admin.chart_analytic.app_register_analytics')
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                @include('templates.crm.admin.chart_analytic.app_browser_analytics')
            </div>
            <div class="col-md-6">
                @include('templates.crm.admin.chart_analytic.app_platform_analytics')
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                @include('templates.crm.admin.chart_analytic.login_log_analytics')
            </div>
        </div>
    </section>

@endsection
