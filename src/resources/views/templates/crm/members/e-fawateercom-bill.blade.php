@extends('templates.crm.client-layout')
@section('content')

    <div class="card">
        <div class="card-content">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-12">
                        <h4 class="font-weight-bold">{{ __('content.your_billing_number_is') }}</h4>
                        <p class="font-weight-bold">{{ $bill_num }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
