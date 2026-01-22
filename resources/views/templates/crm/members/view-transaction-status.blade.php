@extends('templates.crm.client-layout')
@section('content')

    <div class="row">
        <div class="col-12">
            <div class="alert alert-secondary alert-icon-left alert-arrow-left mb-0" role="alert">
                <span class="alert-icon"><i class="las la-hourglass-start"></i></span>
                <p class="font-weight-bold">{{ __('content.request_was_sent_for_review') }}</p>
                <p>{{ __('content.in_progress_transaction_contact', [
                    'SUPPORT_EMAIL' => site_config('site_support_email')
                ]) }}</p>
            </div>
        </div>
    </div>

@endsection
