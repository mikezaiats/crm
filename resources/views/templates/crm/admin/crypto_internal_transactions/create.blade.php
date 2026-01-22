@extends('templates.crm.layout')
@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="card-title">{{ __('content.create') }} {{ __('content.crypto_internal_transactions') }}</h4>
    </div>
    <div class="card-content">
        <div class="card-body">
            <form class="form-horizontal" action="{{ route('crypto-internal-transactions.store') }}" method="POST" enctype="multipart/form-data">
                <div class="form-body">
                    {{ csrf_field() }}
                    <div class="form-group row {{ $errors->has('gateway_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="gateway_id">{{ __('content.payment_gateway') }}</label>
                        <div class="col-md-9">
                            <select id='gateway_id' name="gateway_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.payment_gateway') }}" title="{{ __('content.payment_gateway') }}">
                                <option value=''>{{ __('content.payment_gateway') }}</option>
                                @if (isset($cryptoPaymentGateways))
                                    @foreach ($cryptoPaymentGateways as $gateway)
                                        <option value="{{ $gateway->id }}"
                                            @if (old('gateway_id')==$gateway->id)
                                                selected
                                            @elseif (!old('gateway_id') && request()->get('gateway') == $gateway->slug)
                                                selected
                                            @endif>
                                            {{ $gateway->name }}
                                        </option>
                                    @endforeach
                                @endisset
                            </select>
                            @if ($errors->has('gateway_id'))
                            <span class="help-block">
                                <strong>{{ $errors->first('gateway_id') }}</strong>
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="form-group row @error('type') has-error @enderror">
                        <label class="col-md-3 label-control" for="amount">{{ __('content.type') }}</label>
                        <div class="col-md-9 col-12 @error('type') has-error @enderror">
                            <select name="type" class="form-control selectpicker" data-live-search-placeholder="{{ __('content.type') }}" title="{{ __('content.type') }}">
                                <option value="">{{ __('content.type') }}</option>
                                @foreach ($types as $t)
                                <option value="{{ $t['value'] }}" @if (old('type')==$t['value']) selected @endif>{{ $t['label'] }}</option>
                                @endforeach
                            </select>

                            @error('type')
                            <span class="help-block">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('tx_hash') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="tx_hash">{{__('content.tx_hash')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="tx_hash" name="tx_hash" value="{{ old('tx_hash')}}" class="form-control">
                            @if ($errors->has('tx_hash'))
                            <span class="help-block">
                                <strong>{{ $errors->first('tx_hash') }}</strong>
                            </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('from') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="from">{{__('content.from')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="from" name="from" value="{{ old('from')}}" class="form-control">
                            @if ($errors->has('from'))
                            <span class="help-block">
                                <strong>{{ $errors->first('from') }}</strong>
                            </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('to') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="to">{{__('content.to')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="to" name="to" value="{{ old('to')}}" class="form-control">
                            @if ($errors->has('to'))
                            <span class="help-block">
                                <strong>{{ $errors->first('to') }}</strong>
                            </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('comment') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="comment">{{__('content.comment')}}</label>
                        <div class="col-md-9">
                            <input type="text" id="comment" name="comment" value="{{ old('comment')}}" class="form-control">
                            @if ($errors->has('comment'))
                            <span class="help-block">
                                <strong>{{ $errors->first('comment') }}</strong>
                            </span>
                            @endif
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
