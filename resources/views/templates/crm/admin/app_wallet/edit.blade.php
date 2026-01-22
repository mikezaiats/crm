@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_wallet') }} @else {{__('content.edit_wallet') }} @endisset</h4>
        </div>
        <div class="card-content">
            <div class="card-body">

                <form id="edit-wallet" class="form-horizontal" action="{{ route('app-wallets.update', $app_wallet->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-body">
                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="application_id">{{__('content.username')}}</label>
                            <div class="col-md-9">
                                <input type="text" value="{{ $app_wallet->application->mainUser->full_name }}" readonly class="form-control"/>
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('currency_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="currency_id">{{__('content.currency')}}</label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }}  id="currency_id" name="currency_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.currency') }}" title="{{ __('content.currency') }}">
                                    <option value="">{{ __('content.currency') }}</option>
                                    @foreach($currencies as $currency)
                                    <option value="{{$currency->id}}"
                                        @if($currency->id==$app_wallet->currency_id) selected @endif>{{$currency->currency}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('currency_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('currency_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('balance') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="balance">{{__('content.wallet_balance')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }}  type="text" name="balance" value="{{ (old('balance')) ?: $app_wallet->balance }}" class="form-control"/>
                                @if ($errors->has('balance'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('balance') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @if (!$readonly)
                        <div class="form-actions">
                            <div class="row">
                                <div class="offset-md-3 col-md-9">
                                    <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                </div>
                            </div>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

@endsection
