@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">{{ __('content.Request New Instrument') }}</h4>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" action="{{ route('admin-store-request-instrument') }}" method="POST">
                    <div class="form-body">
                        {{ csrf_field() }}

                        <div class="form-group row {{ $errors->has('user_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="user_id">{{__('content.user_name')}}</label>
                            <div class="col-md-9">
                                <select id="user_id" name="user_id" class="form-control ajax-selectpicker"
                                        data-live-search="true" data-live-search-placeholder="{" title="{{__('content.user_name')}}">
                                </select>
                                @if ($errors->has('user_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('user_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('category_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="product_id">{{ __('content.product_category') }}</label>
                            <div class="col-md-9">
                                <select id="category_id" name="category_id" class="form-control selectpicker text-capitalize" data-live-search="true" data-live-search-placeholder="{{ __('content.category') }}" title="{{ __('content.category') }}">
                                    <option value=''>{{ __('content.category') }}</option>
                                    @foreach($categories as $category)
                                        <option value="{{$category->id}}" @if(old('category_id')==$category->id) selected @endif>{{$category->name}}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('category_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('category_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('platform_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="platform_id">{{ __('content.platform') }}</label>
                            <div class="col-md-9">
                                <select id="platform_id" name="platform_id" class="form-control selectpicker text-uppercase" data-live-search="true" data-live-search-placeholder="{{ __('content.platform') }}" title="{{ __('content.platform') }}">
                                    <option value=''>{{ __('content.platform') }}</option>
                                    @foreach($platforms as $platform)
                                        <option value="{{ $platform->id }}" @if(old('platform_id') == $platform->id) selected @endif>{{ $platform->name }}</option>
                                    @endforeach
                                </select>
                                @if ($errors->has('platform_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('platform_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('symbol') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="symbol">{{__('content.symbol')}}</label>
                            <div class="col-md-9">
                                <input type="text" name="symbol" value="{{ old('symbol')}}" class="form-control" placeholder="{{ __('content.symbol') }}">
                                @if ($errors->has('symbol'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('symbol') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                            <div class="col-md-9">
                                <input type="text" name="name" value="{{ old('name')}}" class="form-control" placeholder="{{ __('content.name') }}">
                                @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('market') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="market">{{__('content.market')}}</label>
                            <div class="col-md-9">
                                <input type="text" name="market" value="{{ old('market')}}" class="form-control" placeholder="{{ __('content.market') }}">
                                @if ($errors->has('market'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('market') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <div class="row">
                            <div class="offset-md-3 col-md-3">
                                <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.request') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
