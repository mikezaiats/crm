@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                @include('templates.crm.admin.chart_analytic.ticket_register_analytics')
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                @include('templates.crm.admin.chart_analytic.ticket_subject_analytics')
            </div>
            <div class="col-md-6">
               @include('templates.crm.admin.chart_analytic.ticket_rate_analytics')
             </div>
        </div>
    </section>

@endsection
