@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_mail_notifier')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('mail-notifiers.store') }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}

                    <div class="form-group row">
                        <div class="offset-md-3 col-md-9">
                            <h6 class="font-weight-bold text-uppercase">{{ __('content.email_body') }}</h6>
                        </div>
                    </div>

                    <div class="form-body">
                        <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="title">{{__('content.title')}}</label>
                            <div class="col-md-9">
                                <input type="text" id="title" name="title" value="{{ (old('title')??'')}}" class="form-control"/>
                                @if ($errors->has('title'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('title') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('message') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="message">{{__('content.message')}}</label>
                            <div class="col-md-9">
                                <textarea rows=10 id="message" name="message" class="form-control wysiwyg-no-tool">{{ old('message')}}</textarea>
                                @if ($errors->has('message'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('message') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9">
                                <h6 class="font-weight-bold text-uppercase">{{ __('content.email_options') }}</h6>
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.entities') }}  </label>
                            <div class="col-md-9">
                                <select name="websites[]" id="websites"
                                class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.entities')}}" title="{{__('content.websites')}}" multiple data-actions-box="true">
                                    @foreach ($entities as $id => $name)
                                        <option @if (old('entities') && in_array($id, old('entities'))) selected @endif  value="{{$id}}">{{$name}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('websites'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('websites') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('countries') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.countries') }}  </label>
                            <div class="col-md-9">
                                <select name="countries[]" id="countries"
                                class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.countries')}}" title="{{__('content.countries')}}" multiple data-actions-box="true">
                                    @foreach ($countries as $country_key => $country_name)
                                        <option @if (old('countries') && in_array($country_key, old('countries'))) selected @endif  value="{{$country_key}}">{{$country_name}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('countries'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('countries') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('app_types') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="app_types">{{ __('content.application_types') }}</label>
                            <div class="col-md-9">
                                <select id="app_types" name="app_types[]" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.application_types') }}"
                                title="{{ __('content.application_types') }}" multiple data-actions-box="true">
                                    @foreach($app_type_ids as $type_id => $type_name)
                                        <option value="{{ $type_id }}"  @if (old('app_types') && in_array($type_id, old('app_types'))) selected @endif>{{ $type_name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('app_types'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('app_types') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('payment_gateways') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="payment_gateways">{{ __('content.made_tx_on') }}</label>
                            <div class="col-md-9">
                                <select id="payment_gateways" name="payment_gateways[]" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{ __('content.payment_gateways') }}"
                                title="{{ __('content.payment_gateways') }}" multiple data-actions-box="true">
                                    @foreach($payment_gateways as $payment_id => $payment_name)
                                        <option value="{{ $payment_id }}"  @if (old('payment_gateways') && in_array($payment_id, old('payment_gateways'))) selected @endif>{{ $payment_name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('payment_gateways'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('payment_gateways') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="status">{{ __('content.status') }}</label>
                            <div class="col-md-9">
                                @foreach($statuses as $status_id => $status_name)
                                    <div class="custom-control custom-radio custom-control-inline">
                                        <input id="{{ $status_name }}" class="custom-control-input" type="radio" name="status" value="{{$status_id}}" @if(old('status')=="$status_id" || empty(old('status')) && $status_id==1) checked @endif>
                                        <label class="custom-control-label" for="{{ $status_name }}"> {{$status_name}}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('status'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('status') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('filters') ? ' has-error' : '' }}">
                            <div class="offset-md-3 col-md-9">
                                @foreach ($filters as $filter)
                                    <div class="custom-control custom-checkbox custom-control-inline">
                                        <input type="checkbox" value="{{ $filter }}" class="custom-control-input" id="{{ $filter }}" name="filters[]" @if(old('filters') && in_array($filter, old('filters'))) checked @endif>
                                        <label class="custom-control-label text-capitalize" for="{{ $filter }}">{{__('content.' . $filter)}}</label>
                                    </div>
                                @endforeach
                                @if ($errors->has('filters'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('filters') }}</strong>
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
