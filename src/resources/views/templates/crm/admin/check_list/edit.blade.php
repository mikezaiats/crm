@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_check_list')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="create-check-list" class="form-horizontal" action="{{ route('check-list.update', $checkList->id) }}" method="POST">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}

                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input {{ $readonly ?? '' }} type="text" id="name" name="name" value="{{ (old('name')) ?: $checkList->name }}" class="form-control" placeholder="{{__('content.name')}}">
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                            <strong>{{ $errors->first('name') }}</strong>
                                        </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('entities') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.entities') }}  </label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }} name="entities[]" id="entities"
                                class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.entities')}}" title="{{__('content.entities')}}" multiple data-actions-box="true">
                                    @foreach ($entities as $id => $name)
                                    <option value="{{$id}}"
                                            @if ($checkList->entities && is_array($checkList->entities) && in_array($id, $checkList->entities)) selected @endif
                                            >{{$name}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('entities'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('entities') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('country_ids') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.countries') }}  </label>
                            <div class="col-md-9">
                                <select {{ $readonly ?? '' }} name="country_ids[]" id="country_ids"
                                class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.countries')}}" title="{{__('content.countries')}}" multiple data-actions-box="true">
                                    @foreach ($countries as $country_key => $country_name)
                                        <option @if ($checkList->countries && is_array($checkList->countries) && in_array($country_key, $checkList->countries)) selected @endif  value="{{$country_key}}">{{$country_name}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('country_ids'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('country_ids') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('payment_ids') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.payment_gateways') }}  </label>
                            <div class="col-md-9">
                                <select name="payment_ids[]" id="payment_ids"
                                class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.payment_gateways')}}" title="{{__('content.payment_gateways')}}" multiple data-actions-box="true">
                                    @foreach ($paymentGateways as $payment_key => $payment_name)
                                        <option @if ($checkList->payment_gateways  && is_array($checkList->payment_gateways) && in_array($payment_key, $checkList->payment_gateways)) selected @endif  value="{{$payment_key}}">{{$payment_name}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('payment_ids'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('payment_ids') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('requirement') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="requirement">{{__('content.requirement')}}</label>
                            <div class="col-md-9">
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input value="1" type="radio" class="custom-control-input" id="mandatory" name="requirement"
                                    @if($checkList->mandatory) checked @endif />
                                    <label class="custom-control-label" for="mandatory">{{__('content.mandatory')}}</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input value="0" type="radio" class="custom-control-input" id="optional" name="requirement"
                                    @if(! $checkList->mandatory) checked @endif/>

                                    <label class="custom-control-label" for="optional">{{__('content.optional')}}</label>
                                </div>
                                @if ($errors->has('requirement'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('requirement') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
