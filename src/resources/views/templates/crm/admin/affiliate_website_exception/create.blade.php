@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{__('content.create_affiliate_websites_exception')}}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('affiliate-website-exceptions.store') }}" method="POST">
                    {{ csrf_field() }}
                    <div class="form-group row {{ $errors->has('affiliate_website_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="name">{{__('content.affiliate_website') }}  </label>
                        <div class="col-md-9">
                            <select name="affiliate_website_id" id="affiliate_website_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.affiliate_website')}}" title="{{__('content.affiliate_website')}}">
                                <option value="">{{ __('content.affiliate_website') }}</option>
                                @foreach ($affiliateWebsites as $site_key => $site_name)
                                    <option @if (old('affiliate_website_id') == $site_key) selected @endif  value="{{$site_key}}">{{$site_name}}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('affiliate_website_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('affiliate_website_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('country_ids') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="name">{{__('content.countries') }} </label>
                        <div class="col-md-9">
                            <select name="country_ids[]" id="country_ids" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.countries')}}" title="{{__('content.countries')}}" multiple data-actions-box="true">
                                @foreach ($countries as $country_key => $country_name)
                                    <option @if (old('country_ids') && in_array($country_key, old('country_ids'))) selected @endif  value="{{$country_key}}">{{$country_name}}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('country_ids'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('country_ids') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('redirect_affiliate_website_id') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="name">{{__('content.redirect_to_website')}}</label>
                        <div class="col-md-9">
                            <select name="redirect_affiliate_website_id" id="redirect_affiliate_website_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.redirect_to_website')}}" title="{{__('content.redirect_to_website')}}">
                                <option value="">{{ __('content.redirect_to_website') }}</option>
                                @foreach ($affiliateWebsites as $site_key => $site_name)
                                    <option @if (old('redirect_affiliate_website_id') == $site_key) selected @endif  value="{{$site_key}}">{{$site_name}}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('redirect_affiliate_website_id'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('redirect_affiliate_website_id') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-group row {{ $errors->has('source') ? ' has-error' : '' }}">
                        <label class="col-md-3 label-control" for="name">{{__('content.source') }} </label>
                        <div class="col-md-9">
                            <select name="source" id="source" class="form-control selectpicker" data-live-search="true"
                                data-live-search-placeholder="{{__('content.source')}}" title="{{__('content.source')}}">
                                <option value="">{{ __('content.source') }}</option>
                                @foreach ($sources as $source_key => $source_name)
                                    <option @if (old('source') == $source_key) selected @endif  value="{{$source_key}}">{{$source_name}}</option>
                                @endforeach
                            </select>
                            @if ($errors->has('source'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('source') }}</strong>
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-9">
                                <button source="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.create') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
