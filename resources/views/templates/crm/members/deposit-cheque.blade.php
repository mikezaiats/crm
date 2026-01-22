@extends('templates.crm.members.deposit-layout')
@section('form-content')

    <div class="row">
        <div class="col-12">
            <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-0" role="alert">
                <span class="alert-icon"><i class="las la-question text-white"></i></span>
                <p>{{ __('content.cheque_deposit_note') }}</p>
            </div>
        </div>
    </div>

@endsection
