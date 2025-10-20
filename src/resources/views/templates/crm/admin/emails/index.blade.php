@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.emails_bulk')}}</h4>
        </div>

        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" id="notification-filter" action="{{ route('bulk-emails.store') }}" method="POST">
                    <div class="form-body">
                        @csrf

                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9">
                                <h6 class="font-weight-bold text-uppercase">{{ __('content.email_body') }}</h6>
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="body">{{ __('content.title') }}</label>
                            <div class="col-md-9">
                                <input name="title" id="title" value="{{ old('title') }}" class="form-control"/>
                                @if ($errors->has('body'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('body') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('body') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="body">{{ __('content.message') }}</label>
                            <div class="col-md-9">
                                <textarea id="body" name="body" class="form-control wysiwyg-no-tool" rows="5">{{ old('body') }}</textarea>
                                @if ($errors->has('body'))
                                    <span class="help-block">
                                    <strong>{{ $errors->first('body') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9">
                                <h6 class="font-weight-bold text-uppercase">{{ __('content.email_options') }}</h6>
                            </div>
                        </div>

                        @if (count($languages))
                            <div class="form-group row {{ $errors->has('language') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="language">{{__('content.language')}}</label>
                                <div class="col-md-9">
                                    <select name="language" class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.language') }}"
                                            title="{{ __('content.language') }}">
                                        @foreach($languages as $lang_code => $lang_name)
                                            <option value="{{ $lang_code }}" @if(old('language') == $lang_code) selected @endif>{{$lang_name}}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('language'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('language') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (count($regulation_entities))
                            <div class="form-group row  {{ $errors->has('regulation_entity') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="regulation_entity">{{__('content.regulation_entity')}}</label>
                                <div class="col-md-9">
                                    <select name="regulation_entity" id="regulation_entity"
                                            class="form-control selectpicker"
                                            title="{{ __('content.regulation_entity') }}"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.regulation_entity') }}">
                                        <option value="">{{ __('content.regulation_entity') }}</option>
                                        @foreach($regulation_entities as $e_key => $e_name)
                                            <option value="{{$e_key}}" @if (old('regulation_entity') == $e_key) selected @endif>{{$e_name}}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('regulation_entity'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('regulation_entity') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (count($countries))
                            <div class="form-group row">
                                <label class="col-md-3 label-control" for="country">{{__('content.country')}}</label>
                                <div class="col-md-9">
                                    <select name="country[]" class="form-control selectpicker"
                                            data-live-search="true" data-live-search-placeholder="{{ __('content.country') }}"
                                            title="{{ __('content.country') }}" multiple>
                                        @foreach($countries as $id => $name)
                                            <option value="{{$name->id}}" @if(old('country') && in_array($name->id, old('country'))) selected @endif>{{$name->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endif

                        <div class="form-group row">
                            <label class="col-md-3 label-control" for="app_type">{{__('content.app_type')}}</label>
                            <div class="col-md-9">
                                <select name="app_type[]" class="form-control selectpicker"
                                        data-live-search="true" data-live-search-placeholder="{{ __('content.app_type') }}"
                                        title="{{ __('content.app_type') }}" multiple>
                                    @foreach($app_types as $id => $name)
                                        <option value="{{$id}}" @if(old('app_type') && in_array($id, old('app_type'))) selected @endif>{{$name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="offset-md-3 col-md-9">
                                <div class="custom-control custom-checkbox custom-control-inline">
                                    <input type="checkbox" value="1" class="custom-control-input" id="archived" name="archived" @if(old('archived')) checked @endif>
                                    <label class="custom-control-label text-capitalize" for="archived">{{__('content.archived')}}</label>
                                </div>

                                <div class="custom-control custom-checkbox custom-control-inline">
                                    <input type="checkbox" value="1" class="custom-control-input" id="has_deposited" name="has_deposited" @if(old('has_deposited')) checked @endif>
                                    <label class="custom-control-label text-capitalize" for="has_deposited">{{__('content.has_deposited')}}</label>
                                </div>

                                <div class="custom-control custom-checkbox custom-control-inline">
                                    <input type="checkbox" value="1" class="custom-control-input" id="has_trading_account" name="has_trading_account" @if(old('has_trading_account')) checked @endif>
                                    <label class="custom-control-label text-capitalize" for="has_trading_account">{{__('content.has_trading_account')}}</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.send') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
