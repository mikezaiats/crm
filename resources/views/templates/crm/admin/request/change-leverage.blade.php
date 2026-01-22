@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.request_change_leverage') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('admin-store-change-leverage') }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row {{ $errors->has('login') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="login">{{ __('content.mt_login') }}</label>
                            <div class="col-md-9">
                                <select id='login' class="form-control ajax-selectpicker" name="login" id="login"
                                     data-live-search="true" data-live-search-placeholder="{{ __('content.login') }}" title="{{ __('content.login') }}">
                                    <option value=''>{{ __('content.login') }}</option>
                                    @foreach ($trading_accounts as $account_id => $account_login)
                                        <option value="{{$account_id}}">
                                            {{ $account_login }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('login'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('login') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div id='leverage' class="form-group row  {{ $errors->has('leverage') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="leverage">{{ __('content.requested_leverage') }}</label>
                            <div class="col-md-9">
                                <select id='leverage-select' class="form-control selectpicker" name="leverage"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.requested_leverage') }}" title="{{ __('content.requested_leverage') }}">
                                    <option value=''>{{ __('content.requested_leverage') }}</option>
                                </select>
                                @if ($errors->has('leverage'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('leverage') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.request') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
