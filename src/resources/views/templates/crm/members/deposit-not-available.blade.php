@extends('templates.crm.members.deposit-layout')
@section('form-content')

    <div class="alert alert-secondary alert-icon-left alert-arrow-left mb-0">
        <span class="alert-icon">
            <i class="la la-question-circle font-weight-bold"></i>
        </span>
        <p class="mb-0">
            {{ __('content.contact_our_customer', [
                    'SUPPORT_EMAIL' => site_config('site_support_email')
            ]) }}
        </p>
    </div>

@endsection