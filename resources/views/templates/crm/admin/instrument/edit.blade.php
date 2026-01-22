@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly){{__('content.show_instrument') }} @else {{__('content.update_instrument') }}  @endisset</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$instrument"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form  class="form-horizontal" action="{{ route('instruments.update', $instrument->id) }}" method="POST" enctype="multipart/form-data">
                    <div class="form-body">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}
                        <input name="locale" type="hidden" value="{{ $instrument->locale }}">

                        @if(in_array('product_category_id', $translatable_fields) || $instrument->locale == 'en')
                            <div class="form-group row {{ $errors->has('product_category_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="product_category_id">{{__('content.category')}}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="product_category_id" name="product_category_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.category')}}" title="{{__('content.category')}}">
                                        <option value="">{{ __('content.category') }}</option>
                                        @foreach($categories as $category)
                                            <option value="{{$category->id}}" @if(old('product_category_id') == $category->id || empty(old('product_category_id')) && $instrument->product_category_id == $category->id)  selected @endif>{{$category->name}}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('product_category_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('product_category_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('instrument_category_id', $translatable_fields) || $instrument->locale == 'en')
                            <div class="form-group row {{ $errors->has('instrument_category_id') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="instrument_category_id">{{__('content.tier_category')}}</label>
                                <div class="col-md-9">
                                    <select {{ $readonly ?? '' }} id="instrument_category_id" name="instrument_category_id" class="form-control selectpicker" data-live-search="true" data-live-search-placeholder="{{__('content.tier_category')}}" title="{{__('content.tier_category')}}">
                                        <option value="">{{ __('content.tier_category') }}</option>
                                        @foreach($dynamicLeverageCategories as $id => $name)
                                            <option value="{{$id}}" @if(old('product_category_id') == $id || empty(old('instrument_category_id')) && $instrument->instrument_category_id == $id)  selected @endif>{{$name}}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('instrument_category_id'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('instrument_category_id') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('symbol', $translatable_fields) || $instrument->locale == 'en')
                            <div class="form-group row {{ $errors->has('symbol') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="symbol">{{__('content.symbol')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="symbol" name="symbol" value="{{ (old('symbol')??$instrument->symbol)}}" class="form-control">
                                    @if ($errors->has('symbol'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('symbol') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('name', $translatable_fields) || $instrument->locale == 'en')
                            <div class="form-group row {{ $errors->has('name') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">{{__('content.name')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="name" name="name" value="{{ (old('name')??$instrument->name)}}" class="form-control">
                                    @if ($errors->has('name'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('stop_level', $translatable_fields) || $instrument->locale == 'en')
                            <div class="form-group row {{ $errors->has('stop_level') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="stop_level">{{__('content.stop_level')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="stop_level" name="stop_level" value="{{ (old('stop_level')??$instrument->stop_level)}}" class="form-control"/>
                                    @if ($errors->has('stop_level'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('stop_level') }}</strong>
                                    </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('digits', $translatable_fields) || $instrument->locale == 'en')
                            <div class="form-group row {{ $errors->has('digits') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="digits">{{__('content.number_of_digits')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="digits" name="digits" value="{{ (old('digits') ?? $instrument->digits)}}" class="form-control" />
                                    @if ($errors->has('digits'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('digits') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('description', $translatable_fields) || $instrument->locale == 'en')
                            <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="description">{{__('content.description')}}</label>
                                <div class="col-md-9">
                                    <textarea {{ $readonly ?? '' }} name="description" rows="8" class="wysiwyg form-control">{{$instrument->description}}</textarea>
                                    @if ($errors->has('description'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('description') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('icon', $translatable_fields) || $instrument->locale == 'en')
                            <div class="form-group row {{ $errors->has('icon') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="icon">{{__('content.icon')}}</label>
                                <div class="col-md-9">
                                    <div class="custom-file">
                                        <input type="file" id="icon" name="icon" value="{{ old('icon')}}" class="custom-file-input">
                                        <label class="custom-file-label" for="icon">{{ __('content.choose_file') }}</label>
                                    </div>
                                    @if ($errors->has('icon'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('icon') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (!$readonly)
                            <div class="form-actions">
                                <div class="row">
                                    <div class="offset-md-3 col-md-9">
                                        <button type="submit" class="btn btn-md btn-outline-dark btn-loading">{{ __('content.update') }}</button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
