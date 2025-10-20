@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.withdraw_fund') }}">
        @slot('prepend')
            @include('templates.crm.partials.view-funds-management-tabs')
        @endslot

        @php
            $has_payment_gateways = isset($payment_gateways) && count($payment_gateways) > 0;
        @endphp

        <div class="row">
            <div class="col-12 @if ($has_payment_gateways) @hideOnMobileMode col-lg-5 @endhideOnMobileMode @endif">
                @if ($has_payment_gateways)
                    @if ((!$slug && has_mobile_token()) || !has_mobile_token())
                        <div class="row">
                            @foreach ($payment_gateways as $method)
                                <div class="col col-4 col-md-3">
                                    <a href="{{ route('withdraw-fund', $method->slug) }}">
                                        <div class="card p-1 border payment-card @if (isset($payment_gateway) && $payment_gateway->slug == $method->slug) active @endif">
                                            @php
                                                $image = $method->icon;
                                                if (isset($method->withdrawal_icon) && $method->withdrawal_icon != null) {
                                                    $image = $method->withdrawal_icon;
                                                }
                                            @endphp
                                            <div class="d-flex justify-content-center align-items-center">
                                                <img class="w-100 icon2" src="{{ asset('storage/payments/' . $image) }}" alt="{{ $method->name }}">
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-12">
                            @if (isset($payment_gateway))
                                <div class="card border p-2">
                                    <h6 class="font-weight-bold">{{ $payment_gateway->name }}</h6>
                                    <div>
                                        <span class="text-secondary font-weight-bold">{{ __('content.fee') }}:</span>
                                        {{ $payment_gateway->withdrawal_fees
                                        ? ($payment_gateway->withdrawal_fees < 1 ? $payment_gateway->withdrawal_fees * 100 : $payment_gateway->withdrawal_fees) . '%'
                                        : __('content.no_fees') }}

                                    </div>
                                    @cannot('access-global-regulation')
                                        <div>
                                            <span class="text-secondary font-weight-bold">{{ __('content.min_withdrawal') }}:</span>
                                            {{ $payment_gateway->min_withdrawal ? '$ ' . $payment_gateway->min_withdrawal : __('content.no_limit') }}
                                        </div>
                                    @endcannot
                                    <div>
                                        <span class="text-secondary font-weight-bold">{{ __('content.max_withdrawal') }}:</span>
                                        {{ $payment_gateway->max_withdrawal ? '$ ' . $payment_gateway->max_withdrawal : __('content.no_limit') }}
                                    </div>
                                    <div>
                                        <span class="text-secondary font-weight-bold">{{ __('content.processing_time') }}:</span>
                                        {{ $payment_gateway->withdrawal_execution_period ?? '-' }}
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <tr>
                        <td colspan="6">
                            <x-no-data img="templates/crm/client/imgs/payment-methods.svg" title="{{ __('content.no_data_available') }}">
                            </x-no-data>
                        </td>
                    </tr>
                @endif
            </div>

            @if ($has_payment_gateways)
                <div class="col-12 @hideOnMobileMode col-lg-7 border-md-start @endhideOnMobileMode">
                    @hasSection('form-content')
                        @yield('form-content')
                    @else
                        @hideOnMobileMode
                            <x-no-data img="templates/crm/client/imgs/payment-methods.svg"
                                title="{{ __('content.please_select_a_payment_method') }}">
                            </x-no-data>
                        @endhideOnMobileMode
                    @endif
                </div>
            @endif
        </div>

        @if (isset($has_crypto_pg) && $has_crypto_pg)
            <div class="mt-2">
                <p class="text-secondary small">* {{ __('content.crypto_processing_time_note') }}</p>
            </div>
        @endif
    </x-page-card>

    @session('fail')
        <script>
            $(document).ready(function(){
                const eventPayload = {
                    event: 'withdraw-failed',
                    succeeded: false,
                    errors: [],
                    data: null,
                };

                window.flutter_inappwebview.callHandler('onMessageReceived', eventPayload);
            });
        </script>
    @endsession
@endsection
