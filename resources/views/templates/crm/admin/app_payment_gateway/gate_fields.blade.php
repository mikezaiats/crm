@php
    $values = [];
    foreach(['account_number','payment_gateway_id', 'extra_data', 'qr_code'] as $field){
        if(old($field) || !isset($app_payment_gateway)){
            $values[$field] = old($field);
        }else{
            $values[$field] = $app_payment_gateway->$field;
        }
    }
@endphp

<input type="hidden" name="slugname" class="slugname" value="">

<div class="form-group row {{ $errors->has('payment_gateway_id') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="payment_gateway_id">{{__('content.payment_gateway')}}</label>
    <div class="col-md-9">
        <select {{ $readonly ?? '' }} id="payment_gateway_id" name="payment_gateway_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.payment_gateway')}}" title="{{__('content.payment_gateway')}}">
          <option value="">{{ __('content.payment_gateway') }}</option>
          @foreach($payment_gateways as $payment_gateway)
            <option value="{{$payment_gateway->id}}" @if($values['payment_gateway_id'] == $payment_gateway->id) selected @endif>
                {{$payment_gateway->name}}
            </option>
          @endforeach
        </select>
        @if ($errors->has('payment_gateway_id'))
          <span class="help-block">
            <strong>{{ $errors->first('payment_gateway_id') }}</strong>
          </span>
		    @endif
	  </div>
</div>

<div class="form-group row {{ $errors->has('wallet_type') ? ' has-error' : '' }} wallet_type" style="display: none">
    <label class="col-md-3 label-control" for="wallet_type">{{ __('content.type') }}</label>
    <div class="col-md-9">
        @php $wallet_type = $values['extra_data']['wallet_type'] ?? null; @endphp
        <select name="wallet_type" id="wallet_type" class="form-control selectpicker"
            data-live-search-placeholder="{{ __('content.type') }}" title="{{ __('content.type') }}">
            <option value="">{{ __('content.type') }}</option>
            <option @if (old('wallet_type') == 'mobile' || $wallet_type == 'mobile') {{ 'selected' }} @endif value="mobile">
                {{ __('content.phone_number') }}
            </option>
            <option @if (old('wallet_type') == 'alias' || $wallet_type == 'alias') {{ 'selected' }} @endif value="alias">
                {{ __('content.alias') }}
            </option>
        </select>

        @if ($errors->has('wallet_type'))
            <span class="help-block">
                <strong>{{ $errors->first('wallet_type') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('coin') ? ' has-error' : '' }} nace-coin" style="display: none">
    <label class="col-md-3 label-control" for="coin">{{ __('content.coin') }}</label>
    <div class="col-md-9">
        <select {{ $readonly ?? '' }} id="coin" name="coin" class="form-control selectpicker" data-live-search="true"
            data-live-search-placeholder="{{ __('content.coin') }}" title="{{ __('content.coin') }}"
            data-old="{{ old('coin') ?? $values['extra_data']['coin'] ?? '' }}">
            <option value="">{{ __('content.coin') }}</option>
        </select>
        @if ($errors->has('coin'))
            <span class="help-block">
                <strong>{{ $errors->first('coin') }}</strong>
            </span>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('qr_code') ? ' has-error' : '' }}" style="display: none" id="qr_code">
    <label class="col-md-3 label-control" for="qr_code">{{__('content.qr_code')}}</label>
    <div class="col-md-9">
        <div class="custom-file">
            <input type="file" id="qr_code" name="qr_code" value="{{ old('qr_code') }}" class="custom-file-input">
            <label class="custom-file-label" for="qr_code">{{ __('content.choose_file') }}</label>
        </div>
        @if ($errors->has('qr_code'))
            <span class="help-block">
                <strong>{{ $errors->first('qr_code') }}</strong>
            </span>
        @endif

        @if ($values['qr_code'])
            <a class="img-viewer-modal d-block mt-1" href="#img-viewer-modal" data-toggle="modal" data-asset-url="{{ asset('storage/qr-codes/'. $values['qr_code']) }}">
                <span class="bg-image-icn w-20" style="background-image:url({{ asset('storage/qr-codes/'. $values['qr_code']) }}); background-size:cover;height:6rem"></span>
            </a>
        @endif
    </div>
</div>

<div class="form-group row {{ $errors->has('account_number') ? ' has-error' : '' }}">
    <label class="col-md-3 label-control" for="account_number">{{__('content.account_number')}}</label>
    <div class="col-md-9">
    	<input {{ $readonly ?? '' }} type="text" name="account_number" class="form-control" value="{{ $values['account_number'] }}"/>
        @if ($errors->has('account_number'))
            <span class="help-block">
                <strong>{{ $errors->first('account_number') }}</strong>
            </span>
        @endif
    </div>
</div>

<div id="fawry" style="display: none;">
    <div class="form-group row  {{ $errors->has('full_name') ? ' has-error' : '' }}">
        <label class="col-md-3 label-control" for="full_name"  >{{ __('content.full_name') }}</label>
        <div class="col-md-9">
            <input type="text" class="form-control" value="{{ $values['extra_data']['full_name'] ?? null }}" name="full_name" placeholder="{{ __('content.full_name') }}">
            @if ($errors->has('full_name'))
                <span class="help-block"><strong>{{ $errors->first('full_name') }}</strong></span>
            @endif
        </div>
    </div>

    <div class="form-group row {{ $errors->has('id_card') ? ' has-error' : '' }}">
        <label for="id_card" class="col-md-3 label-control">{{ __('content.id_card') }}</label>
        <div class="col-md-9">
            <div class="custom-file">
                <input type="file" id="id_card" name="id_card" value="{{ $values['extra_data']['id_card'] ?? null}}" class="custom-file-input">
                <label class="custom-file-label"  for="id_card">{{ __('content.choose_file') }}</label>
            </div>
            @if(isset($values['extra_data']['id_card']))
                <a class="img-viewer-modal d-block mt-1" href="#img-viewer-modal" data-toggle="modal" data-asset-url="{{ isset($values['extra_data']['id_card']) ? asset('storage/payments/'.$values['extra_data']['id_card']) : null }}">
                    <span class="bg-image-icn w-20" style="background-image:url({{ isset($values['extra_data']['id_card']) ? asset('storage/payments/'.$values['extra_data']['id_card']) : null }}); background-size:cover;height:6rem"></span>
                </a>
            @endif

            @if ($errors->has('id_card'))
                <span class="help-block"><strong>{{ $errors->first('id_card') }}</strong></span>
            @endif
        </div>
    </div>
</div>