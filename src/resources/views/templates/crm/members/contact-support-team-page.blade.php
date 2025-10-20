@extends('templates.crm.client-layout')
@section('content')

    <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible" role="alert">
        <span class="alert-icon"><i class="las la-exclamation text-white"></i></span>
        <p class="mb-0">{{ __('content.to_submit_withdrawal_request_contact_customer_service') }}</p>
    </div>

@endsection
