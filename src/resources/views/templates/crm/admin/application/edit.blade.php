@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">@isset($readonly) {{__('content.show_application') }} @else {{__('content.update_application') }} @endisset</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form id="update-app" class="form-horizontal" action="{{ route('applications.update', $application->id) }}" method="POST" enctype="multipart/form-data">
                                <div class="form-body">
                                    {{ csrf_field() }}
                                    {{ method_field('PUT') }}

                                    <div class="form-group row {{ $errors->has('app_type_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="app_type_id">{{__('content.type')}}</label>
                                        <div class="col-md-9">
                                            <select {{ $readonly ?? '' }} name="app_type_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.type')}}" title="{{__('content.type')}}">
                                                <option value="">{{ __('content.type') }}</option>
                                                @foreach($app_types as $app_type)
                                                    <option value="{{$app_type->id}}"
                                                        @if(old('app_type_id') == $app_type->id)
                                                        selected
                                                        @elseif ($application->app_type_id == $app_type->id)
                                                        selected
                                                        @endif
                                                        >{{$app_type->display_name}}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('app_type_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('app_type_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('affiliate_website_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="affiliate_website_id">{{__('content.affiliate_website')}}</label>
                                        <div class="col-md-9">
                                            <select {{ $readonly ?? '' }} name="affiliate_website_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.affiliate_website')}}" title="{{__('content.affiliate_website')}}">
                                                <option value="">{{ __('content.affiliate_website') }}</option>
                                                @foreach($affiliate_websites as $website)
                                                    <option value="{{$website->id}}"
                                                        @if(old('app_type_id') == $website->id)
                                                        selected
                                                        @elseif ($application->affiliate_website_id == $website->id)
                                                        selected
                                                        @endif
                                                        >{{$website->name}}</option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('affiliate_website_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('affiliate_website_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('disabled') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="disabled">{{__('content.disabled')}}</label>
                                        <div class="col-md-9">
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input {{ $readonly ?? '' }} id="disabled_yes" class="custom-control-input" type="radio" name="disabled" value="1" @if ($application->disabledApplication) checked @endif>
                                                <label class="custom-control-label" for="disabled_yes"> {{ __('content.yes') }}</label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input {{ $readonly ?? '' }} id="disabled_no" class="custom-control-input" type="radio" name="disabled" value="0" @if (!$application->disabledApplication) checked @endif>
                                                <label class="custom-control-label" for="disabled_no"> {{ __('content.no') }}</label>
                                            </div>
                                            @if ($errors->has('disabled'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('disabled') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('archived') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="archived">{{__('content.archived')}}</label>
                                        <div class="col-md-9">
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input {{ $readonly ?? '' }} id="archived_yes" class="custom-control-input" type="radio" name="archived" value="1" @if ($application->archivedApplication) checked @endif>
                                                <label class="custom-control-label" for="archived_yes"> {{ __('content.yes') }}</label>
                                            </div>
                                            <div class="custom-control custom-radio custom-control-inline">
                                                <input {{ $readonly ?? '' }} id="archived_no" class="custom-control-input" type="radio" name="archived" value="0" @if (!$application->archivedApplication) checked @endif>
                                                <label class="custom-control-label" for="archived_no"> {{ __('content.no') }}</label>
                                            </div>
                                            @if ($errors->has('archived'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('archived') }}</strong>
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
            </div>
        </div>
    </section>

@endsection
