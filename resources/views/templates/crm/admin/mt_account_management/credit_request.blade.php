@extends('templates.crm.'. (auth()->user()?->isClient() ? 'client-' : '').'layout')
@section('content')

    <div class="card border border-dark shadow-none">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.credit_request') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="credit-request" class="form-horizontal" enctype="multipart/form-data" action="{{ route('manage-mt-accounts.store-credit-request') }}" method="POST">
                    <div class="form-body">
                        @csrf

                        <div class="form-group row  {{ $errors->has('trading_platform') ? ' has-error' : '' }}">
                            <label for="trading_platform" class="col-md-3 label-control">{{ __('content.trading_platform') }}</label>
                            <div class="col-md-9">
                                <select name="trading_platform" class="form-control selectpicker" data-placeholedrt="{{ __('content.trading_platform') }}">
                                    <option value="">{{ __('content.trading_platform') }}</option>
                                    @foreach ($trading_platforms as $id => $name)
                                        <option value="{{ $id }}"
                                        @if(old('trading_platform') == $id)
                                            selected
                                        @endif
                                        > {{ $name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('trading_platform'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('trading_platform') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row  {{ $errors->has('rec_account') ? ' has-error' : '' }}">
                            <label for="rec_account" class="col-md-3 label-control">{{ __('content.rec_account') }}</label>
                            <div class="col-md-9">
                                <input type="text" class="form-control" name="rec_account" placeholder="{{ __('content.rec_account') }}" value="{{ old('rec_account') }}">
                                @if ($errors->has('rec_account'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('rec_account') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('amount') || $errors->has('currency') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="amount">
                                {{ __('content.amount') }}
                            </label>

                            <div class="col-md-9 col-9 {{ $errors->has('amount') ? ' has-error' : '' }}">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="amount" placeholder="{{ __('content.amount') }}" value="{{ (old('amount')) }}">
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            {{ __('content.usd') }}
                                        </span>
                                    </div>
                                </div>
                                @if ($errors->has('amount'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('amount') }}</strong>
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
