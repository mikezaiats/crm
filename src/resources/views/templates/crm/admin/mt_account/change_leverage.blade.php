@extends('templates.crm.client-layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.change_leverage') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('mt-accounts.store-request-change-leverage', $mt_account->id) }}" method="POST">
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row {{ $errors->has('login') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="login">{{ __('content.mt_login') }}</label>
                            <div class="col-md-9">
                                <input readonly class="form-control" name="login" id="login" value="{{ $mt_account->login }}" />
                                @if ($errors->has('login'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('login') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('leverage') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="leverage">{{ __('content.leverage') }}</label>
                            <div class="col-md-9">
                                <select class="form-control selectpicker" name="leverage" id="leverage"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.leverage') }}"
                                    title="{{ __('content.leverage') }}">
                                    <option value=''>{{ __('content.leverage') }}</option>
                                    @foreach ($leverages as $l)
                                        <option value="{{ $l }}"
                                        @if ($current_leverage == $l) disabled @endif
                                        @if (old('leverage') ||$current_leverage == $l) selected @endif
                                        >
                                            1:{{ $l }}
                                        </option>
                                    @endforeach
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
