@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_application')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form id="create-app" class="form-horizontal" action="{{ route('manage-applications.store') }}" method="POST" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="form-body">
                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9">
                                <label class="font-weight-bold mb-0 text-uppercase">{{__('content.application_information')}}</label>
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('app_type_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="app_type_id">{{__('content.type')}}</label>
                            <div class="col-md-9">
                                <select name="app_type_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.type')}}" title="{{__('content.type')}}">
                                    <option value="">{{ __('content.type') }}</option>
                                    @foreach($app_types as $type_id => $name)
                                        <option value="{{ $type_id }}" @if(old('app_type_id') == $type_id) selected @endif>{{ $name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('app_type_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('app_type_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('role_id') ? ' has-error' : '' }} roles none">
                            <label class="col-md-3 label-control" for="role_id">{{__('content.role')}}</label>
                            <div class="col-md-9">
                                <select name="role_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.role')}}" title="{{__('content.role')}}">
                                    <option value="">{{ __('content.role') }}</option>
                                    @foreach($allowed_roles as $role_id => $role_name)
                                        <option value="{{ $role_id }}" @if(old('role_id') == $role_id) selected @endif>{{ $role_name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('role_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('role_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if ($affiliate_websites && count($affiliate_websites) > 0)
                            <div class="form-group row {{ $errors->has('affiliate_website_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="affiliate_website_id">{{__('content.website')}}</label>
                                <div class="col-md-9">
                                    <select name="affiliate_website_id" class="form-control selectpicker"
                                        data-live-search="true" data-live-search-placeholder="{{__('content.website')}}" title="{{__('content.website')}}">
                                        <option value="">{{ __('content.website') }}</option>
                                        @foreach($affiliate_websites as $site_id => $site_name)
                                            <option value="{{ $site_id }}" @if(old('affiliate_website_id') == $site_id) selected @endif>{{ $site_name }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('affiliate_website_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('affiliate_website_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="form-group row {{ $errors->has('wallet_currency') ? ' has-error' : '' }} wallet_currency none">
                            <label class="col-md-3 label-control" for="wallet_currency">{{__('content.wallet_currency')}}</label>
                            <div class="col-md-9">
                                <select class="form-control selectpicker"  data-live-search="true" data-live-search-placeholder="{{ __('content.search') }}" title="{{ __('content.search') }}" name="wallet_currency">
                                    <option value="">{{__('content.wallet_currency') }}</option>
                                    @foreach ($currencies as $currency)
                                        <option value="{{ $currency->id }}" @if(old('wallet_currency') == $currency->id) selected @endif >{{ $currency->code }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('wallet_currency'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('wallet_currency') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('referral_id') ? ' has-error' : '' }} referral_id none">
                            <label class="col-md-3 label-control" for="referral_id">{{__('content.referral')}}</label>
                            <div class="col-md-9">
                                <select name="referral_id" class="ajax-control form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.referral')}}" title="{{__('content.referral')}}">
                                    <option value="">{{ __('content.referral') }}</option>
                                    @foreach($referrals as $referral)
                                        <option value="{{ $referral->id }}" @if(old('referral_id') == $referral->id) selected @endif>{{ $referral->name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('referral_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('referral_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('referral_value') ? ' has-error' : '' }} referral_value none">
                            <label class="col-md-3 label-control" for="referral_value">{{__('content.please_mention') }} </label>
                            <div class="col-md-9">
                                <select
                                    id="referral_value"
                                    name="referral_value"
                                    class="form-control selectpicker ajax-api-selectpicker"
                                    data-live-search="true"
                                    data-abs-ajax-url="{{ route('get-agents-by-name') }}"
                                    title="{{ __('content.name') }}">
                                </select>
                                @if ($errors->has('referral_value'))
                                    <span class="help-block">
                                        {{ $errors->first('referral_value') }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        @include('templates.crm.admin.application.individual')

                        <div class="joint none">
                            @include('templates.crm.admin.application.joint')
                        </div>

                        <div class="corporate none">
                            @include('templates.crm.admin.application.corporate')
                        </div>

                        <div class="form-group row {{ $errors->has('send_mail') ? ' has-error' : '' }}">
                            <div class="offset-md-3 col-md-9">
                                <div class="custom-control custom-checkbox custom-control-inline">
                                    <input type="checkbox" class="custom-control-input" id="send_mail" name="send_mail" value="1" checked />
                                    <label class="custom-control-label" for="send_mail">{{ __('content.send_notification_note') }}</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.register') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
