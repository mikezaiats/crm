@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                @include('templates.crm.admin.chart_analytic.bespoke_request_count_analytics')
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                @include('templates.crm.admin.chart_analytic.bespoke_request_language_analytics')
            </div>
            <div class="col-md-6">
               @include('templates.crm.admin.chart_analytic.bespoke_request_instrument_analytics')
             </div>
        </div>
    </section>

@endsection

