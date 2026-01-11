@extends('templates.crm.layout')
@section('content')

    <section>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">{{__('content.create_new_affiliate_website_configuration')}}</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form class="form-horizontal" action="{{ route('affiliate-website-translatable-configs.store') }}" method="POST">
                                {{ csrf_field() }}

                                <div class="form-group row {{ $errors->has('affiliate_website_id') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="affiliate_website_id">{{__('content.affiliate_website')}}</label>
                                    <div class="col-md-9">
                                        <select id="affiliate_website_id" name="affiliate_website_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.affiliate_website')}}" title="{{__('content.affiliate_website')}}">
                                            <option value="">{{ __('content.affiliate_website') }}</option>
                                            @foreach($affiliate_websites as $aff)
                                                <option value="{{$aff->id}}" @if(old('affiliate_website_id') == $aff->id) selected @endif>{{$aff->name}}</option>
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
                                        <input type="text" id="key" name="key" value="{{ old('key')}}" class="form-control">
                                        @if ($errors->has('key'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('key') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row {{ $errors->has('type') ? ' has-error' : '' }}">
                                    <label class="col-md-3 label-control" for="key">{{__('content.input_type')}}</label>
                                    <div class="col-md-9">
                                        <select name="type" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.input_type')}}" title="{{__('content.input_type')}}">
                                            <option value="">{{ __('content.input_type') }}</option>
                                            @foreach($input_types as $type)
                                                <option value="{{$type}}" @if($type == old('type')) selected @endif >{{$type}}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('type'))
                                            <span class="help-block">
                                                <strong>{{ $errors->first('type') }}</strong>
                                            </span>
                                        @endif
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
            </div>
        </div>
    </section>

@endsection
