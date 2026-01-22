@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.update_mail_notifier')}}</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$mail_notifier"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('mail-notifiers.update', $mail_notifier->id) }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-group row">
                        <div class="offset-md-3 col-md-9">
                            <h6 class="font-weight-bold text-uppercase">{{ __('content.email_body') }}</h6>
                        </div>
                    </div>

                    <div class="form-body">
                        <input name="locale" type="hidden" value="{{ $mail_notifier->locale }}">

                        @if(in_array('title', $translatable_fields) || $mail_notifier->locale == 'en')
                            <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="title">{{__('content.title')}}</label>
                                <div class="col-md-9">
                                    <input type="text" id="title" name="title" value="{{ (old('title')) ?: $mail_notifier->title}}" class="form-control" {{ $readonly ?? '' }}/>
                                    @if ($errors->has('title'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('title') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('message', $translatable_fields) || $mail_notifier->locale == 'en')
                            <div class="form-group row {{ $errors->has('message') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="message">{{__('content.message')}}</label>
                                <div class="col-md-9">
                                    <textarea rows=10 id="message" name="message" class="form-control wysiwyg-no-tool" {{ $readonly ?? '' }}>{{ (old('message')) ?: $mail_notifier->message }}</textarea>
                                    @if ($errors->has('message'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('message') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if ($mail_notifier->locale == 'en')
                            <div class="form-group row">
                                <div class="offset-md-3 col-md-9">
                                    <h6 class="font-weight-bold text-uppercase">{{ __('content.email_options') }}</h6>
                                </div>
                            </div>
                        @endif

                        @if(in_array('websites', $translatable_fields) || $mail_notifier->locale == 'en')
                            <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">{{__('content.entities') }}  </label>
                                <div class="col-md-9">
                                    <select name="websites[]" id="websites" {{ $readonly ?? '' }}
                                    class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.entities')}}" title="{{__('content.entities')}}" multiple data-actions-box="true">
                                        @foreach ($entities as $id => $name)
                                            <option @if (old('websites') && in_array($id, old('websites')) || in_array($id, json_decode($mail_notifier->websites))) selected @endif  value="{{$id}}">{{$name}}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('websites'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('websites') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('countries', $translatable_fields) || $mail_notifier->locale == 'en')
                            <div class="form-group row {{ $errors->has('countries') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">{{__('content.countries') }}  </label>
                                <div class="col-md-9">
                                    <select name="countries[]" id="countries" {{ $readonly ?? '' }}
                                    class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.countries')}}" title="{{__('content.countries')}}" multiple data-actions-box="true">
                                        @foreach ($countries as $country_key => $country_name)
                                            <option @if (old('countries') && in_array($country_key, old('countries')) || in_array($country_key, json_decode($mail_notifier->countries))) selected @endif  value="{{$country_key}}">{{$country_name}}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('countries'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('countries') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('app_types', $translatable_fields) || $mail_notifier->locale == 'en')
                            <div class="form-group row {{ $errors->has('app_types') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="app_types">{{ __('content.application_types') }}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="app_types" name="app_types[]" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.application_types') }}"
                                    title="{{ __('content.application_types') }}" multiple data-actions-box="true">
                                        @foreach($app_types as $type_id => $type_name)
                                            <option value="{{ $type_id }}"
                                             @if (old('app_types') && in_array($type_id, old('app_types'))
                                             || in_array($type_id, json_decode($mail_notifier->app_types))) selected @endif>{{ $type_name }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('app_types'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('app_types') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('payment_gateways', $translatable_fields) || $mail_notifier->locale == 'en')
                            <div class="form-group row {{ $errors->has('payment_gateways') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="payment_gateways">{{ __('content.made_tx_on') }}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="payment_gateways" name="payment_gateways[]" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{ __('content.made_tx_on') }}"
                                    title="{{ __('content.payment_gateways') }}" multiple data-actions-box="true">
                                        @foreach($payment_gateways as $payment_id => $payment_name)
                                            <option value="{{ $payment_id }}"
                                            @if (old('payment_gateways') && in_array($payment_id, old('payment_gateways'))
                                            || in_array($payment_id, json_decode($mail_notifier->payment_gateways) ?? [])
                                            ) selected @endif>{{ $payment_name }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('payment_gateways'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('payment_gateways') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('status', $translatable_fields) || $mail_notifier->locale == 'en')
                            <div class="form-group row {{ $errors->has('status') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="status">{{ __('content.status') }}</label>
                                <div class="col-md-9">
                                    @foreach($statuses as $status_id => $status_name)
                                        <div class="custom-control custom-radio custom-control-inline">
                                            <input {{ $readonly ?? '' }} id="{{ $status_name }}" class="custom-control-input" type="radio" name="status" value="{{$status_id}}"
														  @if(!empty(old('status')) && old('status') == $status_id) checked @elseif($mail_notifier->status == $status_id) checked @endif>
                                            <label class="custom-control-label" for={{ $status_name }}>
																{{$status_name}}
														</label>
                                        </div>
                                    @endforeach
                                    @if ($errors->has('status'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('status') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('filters', $translatable_fields) || $mail_notifier->locale == 'en')
                            <div class="form-group row {{ $errors->has('filters') ? ' has-error' : '' }}">
                                <div class="offset-md-3 col-md-9">
                                    @foreach ($filters as $filter)
                                        <div class="custom-control custom-checkbox custom-control-inline">
                                            <input {{ $readonly ?? '' }} type="checkbox" value="{{ $filter }}" class="custom-control-input" id="{{ $filter }}" name="filters[]" @if(old('filters') && in_array($filter, old('filters')) || in_array($filter, json_decode($mail_notifier->filters))) checked @endif>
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
                        @endif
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
