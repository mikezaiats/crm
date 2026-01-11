@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                @include('templates.crm.admin.chart_analytic.deposits_withdraws')
            </div>
        </div>
    </section>

@endsection
