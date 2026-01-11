@extends('templates.crm.members.deposit-layout')
@section('form-content')

<div class="row">
    <div class="col-12">
        <div class="col-md-12">
            @if ($app_payment_gateways)
                <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-0" role="alert">
                    <span class="alert-icon"><i class="las la-question text-white"></i></span>
                    <p class="font-weight-bold">{{ __('content.cliq_steps') }}</p>
                    <ul>
                        <li>{{ __('content.cliq_step_1') }}</li>
                        <li>{{ __('content.cliq_step_2') }}</li>
                        <li>{{ __('content.cliq_step_3') }}</li>
                        <li>{{ __('content.cliq_step_4', ['alias' => $alias])  }}</li>
                        <li>{{ __('content.cliq_step_5') }}</li>
                    </ul>
                </div>
            @else
                <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-0 py-1"
                    role="alert">
                    <span class="alert-icon"><i class="las la-exclamation text-white"></i></span>
                    <a class="dashed-border"
                        href="{{ route('financial-information', [
                                'type' => 'deposit-fund',
                                'gateway' => $payment_gateway->slug,
                            ]) }}"
                        class="mb-0">
                        {{ __('content.please_add_financial_info') }}
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
