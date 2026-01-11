@extends('templates.crm.client-layout')
@section('content')
    <x-page-card title="{{ __('content.Request MAM Attach') }}">
        <form class="form-horizontal" action="{{ route('store-request-attach') }}" method="POST" enctype="multipart/form-data">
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
                        <select id="mam_login" name="mam_login" class="form-control selectpicker" data-live-search="true"
                            data-live-search-placeholder="{{ __('content.mam_login') }}"
                            title="{{ __('content.mam_login') }}">
                            <option value=''>{{ __('content.mam_login') }}</option>
                            @foreach ($mam_accounts as $m_account)
                                <option value="{{ $m_account->id }}" @if (old('mam_login') == $m_account->id) selected @endif>
                                    {{ $m_account->login }}</option>
                            @endforeach
                        </select>
                        @if ($errors->has('mam_login'))
                            <span class="help-block">
                                <strong>{{ $errors->first('mam_login') }}</strong>
                            </span>
                        @endif
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('trading_poa') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="certificate">{{ __('content.trading_poa') }}</label>
                    <div class="col-md-9">
                        <div class="custom-file">
                            <input type="file" id="trading_poa" name="trading_poa" class="custom-file-input">
                            <label class="custom-file-label" for="trading_poa">{{ __('content.choose_file') }}</label>
                            @if ($errors->has('trading_poa'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('trading_poa') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('profit_tranfer') ? ' has-error' : '' }}">
                    <label class="col-md-3 label-control" for="certificate">{{ __('content.profit') }}
                        {{ __('content.transfer') }}</label>
                    <div class="col-md-9">
                        <div class="custom-file">
                            <input type="file" id="profit_tranfer" name="profit_tranfer" class="custom-file-input">
                            <label class="custom-file-label" for="profit_tranfer">{{ __('content.choose_file') }}</label>
                            @if ($errors->has('profit_tranfer'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('profit_tranfer') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="form-group row {{ $errors->has('terms') ? ' has-error' : '' }}">
                    <div class="offset-md-3 col-md-9">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" value="1" class="custom-control-input font-weight-bold"
                                name="terms" id="terms" @if (old('terms')) checked @endif>
                            <label class="custom-control-label text-justify" for="terms">
                                {{ __('content.client_request_attach_mam_terms') }}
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
                            <x-button type="submit" class=" btn-loading">{{ __('content.request') }}</x-button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </x-page-card>
@endsection
