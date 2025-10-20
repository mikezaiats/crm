@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.transfer_fund') }}">
        @slot('prepend')
            @include('templates.crm.partials.view-funds-management-tabs')
        @endslot
        <form id="transfer-fund" class="form-horizontal" enctype="multipart/form-data"
            action="{{ route('store-transfer-fund') }}" method="POST">
            <div class="form-body">

                {{ method_field('PUT') }}
                {{ csrf_field() }}

                <div class="form-group row  {{ $errors->has('transfer_from') ? ' has-error' : '' }}">
                    <label for="transfer_from" class="col-md-3 label-control">{{ __('content.from') }}</label>
                    <div class="col-md-6">
                        <select required name="transfer_from" class="form-control selectpicker"
                            data-live-search-style="contains" data-live-search="true"
                            data-live-search-placeholder="{{ __('content.from') }}" title="{{ __('content.from') }}">
                            @foreach ($mt_accounts_arr as $account_id => $account_login)
                                @php
                                    $subtitle = [];
                                    foreach ($account_login as $k => $v) {
                                        if (!in_array($k, ['login', 'account_name'])) {
                                            $subtitle[] = __("content.$k") . ': ' . $v;
                                        }
                                    }
                                    $login = $account_login['login'];
                                    $account_name = $account_login['account_name'] ?? null;
                                @endphp
                                <option
                                    data-content="
                                        <div class='mb-05'>{{ $login }}
                                            @if ($account_name) <b class='text-muted float-right ml-1'>({{ $account_name }})</b> @endif
                                        </div>
                                        <div class='text-muted'> {{ join(' | ', $subtitle) }} </div>"
                                    value="{{ $account_id }}" data-currency="{{ $account_login['currency'] ?? '' }}"
                                    @if (old('transfer_from') == $account_id) selected @endif>
                            {{ $login }}
                            </option>
                            @endforeach
                        </select>
                        @if ($errors->has('transfer_from'))
                            <span class="help-block">
                                <strong>{{ $errors->first('transfer_from') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row  {{ $errors->has('transfer_to') ? ' has-error' : '' }}">
                    <label for="transfer_to" class="col-md-3 label-control">{{ __('content.to') }}</label>
                    <div class="col-md-6">
                        <select required name="transfer_to" class="form-control selectpicker" data-live-search="true"
                            data-live-search-placeholder="{{ __('content.to') }}" title="{{ __('content.to') }} "
                            id="transfer_to"></select>
                        @if ($errors->has('transfer_to'))
                            <span class="help-block">
                                <strong>{{ $errors->first('transfer_to') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row  {{ $errors->has('user_app_id') ? ' has-error' : '' }} none user_name">
                    <label for="user_app_id" class="col-md-3 label-control">{{ __('content.client_name') }}</label>
                    <div class="col-md-6">
                        <select name="user_app_id" class="form-control selectpicker" data-live-search="true"
                            data-live-search-placeholder="{{ __('content.client_name') }}"
                            title="{{ __('content.client_name') }}"></select>
                        @if ($errors->has('user_app_id'))
                            <span class="help-block">
                                <strong>{{ $errors->first('user_app_id') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('transfer_amount') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="nmae">{{ __('content.amount') }}</label>
                    <div class="col-md-6">
                        <input required type="text" name="transfer_amount" class="form-control mb-1 mb-md-0"
                            placeholder="{{ __('content.amount') }}" value="{{ old('transfer_amount') }}" />
                        @if ($errors->has('transfer_amount'))
                            <span class="help-block">
                                <strong>{{ $errors->first('transfer_amount') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="form-actions">
                <div class="row">
                    <div class="offset-md-3 col-md-3">
                        <x-button type="button" class="submit-transfer-funds-btn transfer-funds">
                            {{ __('content.transfer') }}
                        </x-button>
                    </div>
                </div>
            </div>
        </form>
    </x-page-card>
@endsection

@section('scripts')
    <script>
        message = "{!! __('content.confirm_tranfer_funds') !!}"
        $('.submit-transfer-funds-btn').on('click', function() {
            transfer_to = $('select[name="transfer_to"] option:selected').text();
            currency = $('select[name="transfer_from"] option:selected').data('currency');
            transfer_amount = $('input[name="transfer_amount"]').val();

            user_name = ' ';
            if ($('.user_name').css('display') != 'none') {
                user_name = $('select[name="user_app_id"] option:selected').text();
            }

            if (transfer_to == '' || transfer_amount == '' || user_name == '') {
                $('#transfer-fund').submit();
                return false;
            }

            custom_message = message
            custom_message = custom_message.replace(':account', transfer_to + (user_name == ' ' ? '' : (' - ' + user_name)))
            custom_message = custom_message.replace(':amount', transfer_amount)
            custom_message = custom_message.replace(':currency', currency)

            $('.model-message').html(custom_message)

            $("#confirm-transfer-btn").off('click').on('click', function() {
                $('#transfer-fund').submit();
                $("#confirmation-transfer-funds-modal button").addClass('disabled');
            });

            $("#confirmation-transfer-funds-modal").modal('show');
        })

        $('#confirmation-transfer-funds-modal').on('hidden.bs.modal', function(e) {
            $('.submit-transfer-funds-btn').removeClass('disabled');
            $('#confirmation-transfer-funds-modal button').removeClass('disabled');
        })
    </script>

    @session('fail')
        <script>
            $(document).ready(function(){
                const eventPayload = {
                    event: 'transfer-fund-failed',
                    succeeded: false,
                    errors: [],
                    data: null,
                };

                window.flutter_inappwebview.callHandler('onMessageReceived', eventPayload);
            });
        </script>
    @endsession

    @session('success')
        <script>
            $(document).ready(function(){
                const eventPayload = {
                    event: 'transfer-fund-success',
                    succeeded: true,
                    errors: [],
                    data: null,
                };

                window.flutter_inappwebview.callHandler('onMessageReceived', eventPayload);
            });
        </script>
    @endsession
@endsection
