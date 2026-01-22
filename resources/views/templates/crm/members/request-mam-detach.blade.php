@extends('templates.crm.client-layout')
@section('content')
    <x-page-card title="{{ __('content.Request MAM Detach') }}">
        <form class="form-horizontal" id="mam-detach" action="{{ route('store-request-detach') }}" method="POST">
            <div class="form-body">
                {{ csrf_field() }}

                <div class="form-group row {{ $errors->has('login') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="login">{{ __('content.login') }}</label>
                    <div class="col-md-9">
                        <select id="login" name="login" class="form-control selectpicker" data-live-search="true"
                            data-live-search-placeholder="{{ __('content.login') }}" title="{{ __('content.login') }}">
                            <option value=''>{{ __('content.login') }}</option>
                            @foreach ($trading_accounts as $t_account)
                                <option value="{{ $t_account->id }}" @if (old('login') == $t_account->id) selected @endif>
                                    {{ $t_account->login }}</option>
                            @endforeach
                        </select>
                        @if ($errors->has('login'))
                            <span class="help-block">
                                <strong>{{ $errors->first('login') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('mam_login') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="mam_login">{{ __('content.mam_login') }}</label>
                    <div class="col-md-9">
                        <input id="mam_login" name="mam_login" class="form-control" title="{{ __('content.mam_login') }}"
                            readonly>
                        @if ($errors->has('mam_login'))
                            <span class="help-block">
                                <strong>{{ $errors->first('mam_login') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('terms') ? ' has-error' : '' }}">
                    <div class="offset-md-3 col-md-9">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" value="1" class="custom-control-input font-weight-bold"
                                name="terms" id="terms" @if (old('terms')) checked @endif>
                            <label class="custom-control-label text-justify" for="terms">
                                {{ __('content.client_request_detach_mam_terms') }}
                            </label>
                        </div>
                        @if ($errors->has('terms'))
                            <span class="help-block">
                                <strong>{{ $errors->first('terms') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="offset-md-3 col-md-3">
                            <x-button type="submit" class="btn-loading">{{ __('content.request') }}
                            </x-button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </x-page-card>
@endsection
