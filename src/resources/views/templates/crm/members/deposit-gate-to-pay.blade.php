@extends('templates.crm.members.deposit-layout')
@section('form-content')

    <form class="form-horizontal" id="g2p-deposit" enctype="multipart/form-data" action="{{ route('store-gatetopay-deposit') }}"  method="POST">
        <div class="form-body">
            {{ method_field('PUT') }}
            {{ csrf_field() }}

            <input type="hidden" name="slug" value="{{ $payment_gateway->slug }}">
            <input type="hidden" name="payment_gateway_id" value="{{ $payment_gateway->id }}">

            @if ($cards->isEmpty())
                @if ($order_status_request && (in_array('1', $order_status_request) || in_array('0', $order_status_request)))
                    @if (in_array('1', $order_status_request))
                        <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-0" role="alert">
                            <span class="alert-icon"><i class="las la-exclamation text-white"></i></span>
                            <h4 class="font-weight-bold">{{ __('content.congratulations') }}</h4>
                            <p class="font-weight-bold">{{ __('content.ingot_card_activate_steps_1') }}</p>
                            <ul>
                                <li>{{ __('content.ingot_card_activate_steps_2') }}</li>
                                <li>{{ __('content.ingot_card_activate_steps_3') }}</li>
                            </ul>

                            <p class="font-weight-bold mt-1">{{ __('content.ingot_card_activate_steps_5') }}</p>
                            <p>{{ __('content.ingot_card_activate_steps_6') }}</p>
                        </div>
                    @elseif (in_array('0', $order_status_request))
                        <div class="form-group row">
                            <div class="offset-md-2 col-md-8 col-12">
                                <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-0" role="alert">
                                    <span class="alert-icon"><i class="las la-exclamation text-white"></i></span>
                                    @if ($user->can('approved-account'))
                                        {!! __('content.you_already_have_an_ingot_card_request') !!}
                                    @else
                                        {!! trans('content.unable_to_request_a_card', [
                                            'url' => route('verification'),
                                        ]) !!}
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                @else
                    <div class="form-group row">
                        <div class="col-md-12 col-12">
                            <div class="alert alert-secondary alert-icon-left alert-arrow-left alert-dismissible mb-0" role="alert">
                                <span class="alert-icon"><i class="las la-exclamation text-white"></i></span>
                                @if ($user->can('approved-account'))
                                    <p>{{ __('content.request_card_note') }}</p>

                                    <a class="mb-0 mt-05 text-white btn btn-dark c-btn-rounded-xl c-btn-sm"
                                        href="{{ route('create-request-card') }}">
                                        {{ __('content.request_card') }}
                                    </a>

                                @else
                                    {!! trans('content.unable_to_request_a_card', [
                                        'url' => route('verification'),
                                    ]) !!}

                                    <script>
                                        $(document).ready(function(){
                                            const eventPayload = {
                                                event: 'verify-your-account',
                                                succeeded: false,
                                                errors: [],
                                                data: null,
                                            };

                                            window.flutter_inappwebview.callHandler('onMessageReceived', eventPayload);
                                        });
                                    </script>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            @else
                @if (!session()->has('show_otp') && !session()->get('show_otp'))
                    <div class="form-group row @error('card_id') has-error @enderror">
                        <label class="col-md-3 label-control" for="amount">{{ __('content.visa_or_mastercard') }}</label>
                        <div class="col-md-9 col-12 @error('card_id') has-error @enderror">
                            <select name="card_id" class="form-control selectpicker"
                                data-live-search-placeholder="{{ __('content.select') }}"
                                title="{{ __('content.select') }}">
                                <option value="">{{ __('content.select') }}</option>
                                @foreach ($cards as $card)
                                    <option value="{{ $card['cardId'] }}"
                                        @if (old('card_id') == $card['cardId']) selected @endif>
                                        {{ $card['cardNumber'] }}</option>
                                @endforeach
                            </select>

                            @error('card_id')
                                <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('amount') || $errors->has('currency') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="amount">{{ __('content.amount') }}</label>
                        <div class="col-md-6 col-6 @error('amount') has-error @enderror">
                            <input type="text" class="form-control" name="amount"
                                placeholder="{{ __('content.amount') }}" value="{{ old('amount') }}">

                            @error('amount')
                                <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="col-md-3 col-6 @error('currency') has-error @enderror">
                            <select name="currency" class="form-control selectpicker"
                                data-live-search-placeholder="{{ __('content.currency') }}"
                                title="{{ __('content.currency') }}">
                                <option value="">{{ __('content.currency') }}</option>
                                @foreach ($deposit_currencies as $currency)
                                    <option @if (old('currency') == $currency->id) {{ 'selected' }} @endif
                                        value="{{ $currency->id }}">{{ $currency->code }}</option>
                                @endforeach
                            </select>
                            @error('currency')
                                <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row @error('card_expiry_date') has-error @enderror">
                        <label class="col-md-3 label-control"
                            for="card_expiry_date">{{ __('content.card_expiry_date') }}</label>
                        <div class="col-md-4 col-6  @error('month') has-error @enderror">
                            <input type="text" class="form-control" name="month"
                                placeholder="{{ __('content.month') . ' ' . '01' }}" value="{{ old('month') }}">

                            @error('month')
                                <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="col-md-5 col-6 @error('year') has-error @enderror">
                            <input type="text" class="form-control" name="year"
                                placeholder="{{ __('content.year') . ' ' . '25' }}" value="{{ old('year') }}">

                            @error('year')
                                <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    @if ($mt_real_accounts)
                        <div class="form-group row {{ $errors->has('mt_account') ? ' has-error' : '' }}">
                            <label for="mt_account"  class="col-md-3 label-control">{{ __('content.funds_account') }}</label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }} name="mt_account" class="form-control selectpicker" data-live-search="true"
                                    data-live-search-placeholder="{{ __('content.funds_account') }}"
                                    title="{{ __('content.funds_account') }}">
                                    @foreach ($mt_real_accounts as $accountId => $accountLogin)
                                        <option @if (old('mt_account') == $accountId) selected @endif value="{{ $accountId }}">
                                            {{ $accountLogin}}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('mt_account'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('mt_account') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif
                @endif

                @if (session()->has('show_otp') && session()->get('show_otp'))
                    <div class="form-group row @error('otp') has-error @enderror">
                        <label class="col-md-3 label-control" for="otp">{{ __('content.otp') }}</label>
                        <div class="col-md-9 col-9 @error('otp') has-error @enderror  ">
                            <input type="text" class="form-control otp_request" name="otp"
                                placeholder="{{ __('content.otp') }}" value="{{ old('otp', $user->otp) }}">

                            @error('otp')
                                <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row @error('confirmation') has-error @enderror">
                        <div class="offset-md-3 col-md-9">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input font-weight-bold "
                                    name="confirmation" id="confirmation"
                                    @if (old('confirmation')) checked @endif>
                                <label class="custom-control-label" for="confirmation">{!! __('content.deposit_withdraw_policy', [
                                    'URL' => $transaction_policy ? asset('storage/account-forms/' . $transaction_policy) : '#',
                                ]) !!}</label>
                            </div>

                            @error('confirmation')
                                <span class="help-block">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    @cannot('access-asic-domain')
                        <div class="form-group row {{ $errors->has('deposit_confirmation') ? ' has-error' : '' }}">
                            <div class="offset-md-3 col-md-9">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" value="1" class="custom-control-input font-weight-bold"
                                        name="deposit_confirmation" id="deposit_confirmation"
                                        @if (old('deposit_confirmation')) checked @endif>
                                    <label class="custom-control-label"
                                        for="deposit_confirmation">{!! __('content.thirda_party_note') !!}</label>
                                </div>
                                @if ($errors->has('deposit_confirmation'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('deposit_confirmation') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endcannot
                @endif

                <div class="row">
                    @if (session()->has('show_otp') && session()->get('show_otp'))
                        <div class="offset-md-3 col-md-9">
                            <div class="justify-content-between">
                                <input id="step" type="hidden" name="step" value="1">
                                <x-button color="danger" type="submit" onclick="changeStep()">
                                    {{ __('content.back') }}
                                </x-button>

                                <x-button type="submit">
                                    @if (session()->has('show_otp') && session()->get('show_otp'))
                                        {{ __('content.confirm') }}
                                    @else
                                        {{ __('content.request_otp') }}
                                    @endif
                                </x-button>
                            </div>
                        </div>
                    @else
                        <div class="offset-md-3 col-md-9">
                            <x-button type="submit">
                                {{ __('content.request_otp') }}
                            </x-button>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </form>

    <script>
        function changeStep() {
            document.getElementById('step').value = 0;
            $("#g2p-deposit").submit();
        }
    </script>
@endsection
