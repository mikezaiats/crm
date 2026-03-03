@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                @include('templates.crm.admin.chart_analytic.mt_register_analytics')
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 col-12">
                @include('templates.crm.admin.chart_analytic.mt_groups_analytics')
            </div>
            
            <div class="col-md-6 col-12">
                @include('templates.crm.admin.chart_analytic.mt_countries_analytics')
            </div>
        </div>
    </section>

@endsection
