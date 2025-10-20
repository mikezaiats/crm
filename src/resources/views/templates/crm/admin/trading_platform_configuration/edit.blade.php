@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">@isset($readonly) {{__('content.show_platform_config') }} @else {{__('content.edit_platform_config') }}  @endisset</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form  class="form-horizontal" action="{{ route('trading-platform-configurations.update', $platform_config->id) }}" method="POST">
                                <div class="form-body">
                                    {{ csrf_field() }}
                                    {{ method_field('PUT') }}

                                    <div class="form-group row {{ $errors->has('trading_platform_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="trading_platform_id">{{__('content.platform')}}</label>
                                        <div class="col-md-9">
                                            <select {{ $readonly ?? '' }} id="trading_platform_id" name="trading_platform_id" class="form-control">
                                                <option value=''>- {{__('content.platform') }} -</option>
                                                @foreach($platforms as $platform)
                                                    <option value="{{$platform->id}}" @if (old('trading_platform_id') && old('trading_platform_id') == $platform->id) selected @elseif($platform_config->trading_platform_id == $platform->id) selected @endif> {{$platform->name}} </option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('trading_platform_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('trading_platform_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('affiliate_website_id') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="affiliate_website_id">{{__('content.affiliate_websites')}}</label>
                                        <div class="col-md-9">
                                            <select {{ $readonly ?? '' }} id="affiliate_website_id" name="affiliate_website_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.affiliate_websites')}}" title="{{__('content.affiliate_websites')}}">
                                                <option value="">{{ __('content.affiliate_websites') }}</option>
                                                @foreach($affiliate_websites as $aff)
                                                    <option value="{{$aff->id}}"
                                                        @if (old('affiliate_website_id') == $aff->id)
                                                            selected
                                                        @elseif($platform_config->affiliate_website_id == $aff->id)
                                                            selected
                                                        @endif>
                                                        {{$aff->name}}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @if ($errors->has('affiliate_website_id'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('affiliate_website_id') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('key') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="key">{{__('content.key')}}</label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="text" id="key" name="key" value="{{ (old('key')) ?? $platform_config->key }}" class="form-control">
                                            @if ($errors->has('key'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('key') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="form-group row {{ $errors->has('value') ? ' has-error' : '' }}">
                                        <label class="col-md-3 label-control" for="value">{{__('content.value')}}</label>
                                        <div class="col-md-9">
                                            <input {{ $readonly ?? '' }} type="text" id="value" name="value" value="{{ (old('value')) ?? $platform_config->value }}" class="form-control">
                                            @if ($errors->has('value'))
                                                <span class="help-block">
                                                    <strong>{{ $errors->first('value') }}</strong>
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
