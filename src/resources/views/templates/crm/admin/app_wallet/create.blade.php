@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_wallet')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="create-wallet" class="form-horizontal" action="{{ route('app-wallets.store') }}" method="POST">
                    {{ csrf_field() }}

                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('application_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="application_id">{{__('content.user_name')}}</label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }} id="application_id" name="application_id" class="form-control selectpicker"
                                data-live-search="true" data-live-search-placeholder="{{__('content.user_name')}}" title="{{__('content.user_name')}}">
                                    <option value="">{{ __('content.user_name') }}</option>
                                    @foreach($applications as $app)
                                        <option value="{{$app->application_id}}"
                                            @if(old('application_id') == $app->application_id)
                                                selected
                                            @endif>
                                            {{ $app->first_name }} {{ $app->last_name ?? '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('application_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('application_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('currency_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="currency_id">{{__('content.currency')}}</label>
                            <div class="col-md-9">
                                <select id="currency_id" name="currency_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.currency')}}" title="{{__('content.currency')}}">
                                    <option value="">{{ __('content.currency') }}</option>
                                    @foreach($currencies as $currency)
                                    <option value="{{$currency->id}}"
                                    @if(old('currency_id')==$currency->id)
                                        selected
                                    @endif
                                    >
                                    {{$currency->currency}}</option>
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
                                <input class="form-control" type="text" name="balance">
                                @if ($errors->has('balance'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('balance') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
