@extends('templates.crm.client-layout')
@section('content')

    <x-page-card title="{{ __('content.open_a_demo_account') }}">
        @php
            $can_open_demo = auth()->user()->can('auth-open-demo-account');
        @endphp
        @if (!$can_open_demo)
            <div class="alert alert-danger alert-icon-left mb-0" role="alert">
                <span class="alert-icon"><i class="la la-exclamation-circle text-danger"></i></span>
                <p class="mb-0">
                    {{ __('content.you_cannot_open_account_account') }}
                </p>
            </div>
        @else
            <form id="open-demo-account" class="form-horizontal" enctype="multipart/form-data"
                action="{{ route('store-demo-account') }}" method="POST">
                <div class="form-body">
                    {{ method_field('PUT') }}
                    {{ csrf_field() }}
                    <input type="hidden" name="account_type" value="demo" />

                    <div class="form-group row {{ $errors->has('trading_platform') ? ' has-error' : '' }} demo">
                        <label for="rading_platform"
                            class="col-md-3 font-weight-bold label-control">{{ __('content.platform') }}</label>
                        <div class="col-md-6">
                            <select class="form-control selectpicker" name="trading_platform"
                                data-live-search="true" data-live-search-placeholder="{{ __('content.platform') }}"
                                title="{{ __('content.platform') }}">
                                @foreach ($trading_platforms as $p_id => $p_name)
                                    <option class="text-uppercase"
                                        @if (old('trading_platform') == $p_id) {{ 'selected' }} @endif
                                        value="{{ $p_id }}">{{ $p_name }}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('trading_platform'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('trading_platform') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('group') ? ' has-error' : '' }}">
                        <label for="group" class="col-md-3 label-control">{{ __('content.account_type') }}</label>
                        <div class="col-md-6">
                            <select name="group" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.account_type') }}"
                                title="{{ __('content.account_type') }}">
                                <option value="">{{ __('content.account_type') }}</option>
                            </select>
                            @if ($errors->has('group'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('group') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('balance') ? ' has-error' : '' }} none balance">
                        <label for="balance" class="col-md-3 label-control">{{ __('content.balance') }}</label>
                        <div class="col-md-6">
                            <select name="balance" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.balance') }}"
                                title="{{ __('content.balance') }}">
                                <option value="">{{ __('content.balance') }}</option>
                            </select>
                            @if ($errors->has('balance'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('balance') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('leverage') ? ' has-error' : '' }} none leverage">
                        <label for="leverage" class="col-md-3 label-control">{{ __('content.leverage') }}</label>
                        <div class="col-md-6">
                            <select name="leverage" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.leverage') }}"
                                title="{{ __('content.leverage') }}">
                                <option value="">{{ __('content.leverage') }}</option>
                            </select>
                            @if ($errors->has('leverage'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('leverage') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('metatrader_password') ? ' has-error' : '' }}">
                        <label for="metatrader_password" class="col-md-3 label-control">
                            {{ __('content.mt_password') }}
                            <span data-placement="top" data-title="tooltip" class="d-inline-block"
                                data-original-title="{{ __('content.mt_password_pattern') }}">
                                <i class="las la-question ml-05"></i>
                            </span>
                        </label>
                        <div class="col-md-6">
                            <input type="password" class="form-control" name="metatrader_password"
                                autocomplete="new-password" placeholder="{{ __('content.mt_password') }}"
                                value="{{ old('metatrader_password') }}">
                            @if ($errors->has('metatrader_password'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('metatrader_password') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row">
                        <div class="offset-md-3 col-md-6">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" value="1" class="custom-control-input" name="send_reports" id="send_reports">
                                <label class="custom-control-label" for="send_reports">
                                    {{ __('content.account_status_report') }}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-actions">
                    <div class="row">
                        <div class="offset-md-3 col-md-3">
                            <x-button type="submit" class="btn-loading">{{ __('content.open_an_account') }}</x-button>
                        </div>
                    </div>
                </div>
            </form>
        @endif
    </x-page-card>

    @session('fail')
        <script>
            $(document).ready(function() {
                const eventPayload = {
                    event: 'open-demo-account-fail',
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
            $(document).ready(function() {
                const eventPayload = {
                    event: 'open-demo-account-success',
                    succeeded: true,
                    errors: [],
                    data: null,
                };

                window.flutter_inappwebview.callHandler('onMessageReceived', eventPayload);
            });
        </script>
    @endsession
@endsection
