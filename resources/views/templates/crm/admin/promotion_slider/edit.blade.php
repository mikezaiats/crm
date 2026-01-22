@extends('templates.crm.layout')
@section('content')

    <div class="card">
        <div class="card-header">
            <h4 class="card-title">@isset($readonly) {{__('content.show_slider') }} @else {{__('content.update_slider') }}  @endisset</h4>
            <div class="heading-elements">
                <x-language-translatable-switcher :model="$slider"/>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <form class="form-horizontal" enctype="multipart/form-data" action="{{ route('promotion-sliders.update', $slider->id) }}" method="POST">
                    {{ csrf_field() }}
                    {{ method_field('PUT') }}

                    <div class="form-body">
                        <input name="locale" type="hidden" value="{{ $slider->locale }}">

                        @if(in_array('title', $translatable_fields) || $slider->locale == 'en')
                            <div class="form-group row {{ $errors->has('title') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="title">{{__('content.title')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="title" name="title" value="{{ (old('title')) ?: $slider->title }}" class="form-control">
                                    @if ($errors->has('title'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('title') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('description', $translatable_fields) || $slider->locale == 'en')
                            <div class="form-group row {{ $errors->has('description') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="name">{{__('content.description')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="description" name="description" value="{{ (old('description')) ?: $slider->description }}" class="form-control">
                                    @if ($errors->has('description'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('description') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('attachment', $translatable_fields) || $slider->locale == 'en')
                            <div class="form-group row {{ $errors->has('attachment') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="user_id">{{__('content.attachment')}}</label>
                                <div class="col-md-9">
                                    <div class="custom-file">
                                        <input {{ $readonly ?? '' }} type="file" id="attachment" name="attachment" value="{{ old('attachment')}}" class="custom-file-input">
                                        <label class="custom-file-label" for="attachment">{{ __('content.choose_file') }}</label>
                                    </div>
                                    @if ($errors->has('attachment'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('attachment') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('link', $translatable_fields) || $slider->locale == 'en')
                            <div class="form-group row {{ $errors->has('link') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="link">{{__('content.link')}}</label>
                                <div class="col-md-9">
                                    <input {{ $readonly ?? '' }} type="text" id="link" name="link" value="{{ (old('link')) ?: $slider->link }}" class="form-control">
                                    @if ($errors->has('link'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('link') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="form-group row {{ $errors->has('app_types') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="app_types">{{__('content.make_it_visible_in') . ' '. __('content.types')}}</label>
                            <div class="col-md-9">
                                <select name="app_types[]" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.type') }}"
                                    title="{{ __('content.app_type') }}" multiple multiple data-actions-box="true">
                                    @foreach ($app_types as $id => $name)
                                        <option value="{{ $id }}" @if (in_array($id, $slider->app_types)) selected @endif>
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('app_types'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('app_types') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row {{ $errors->has('order_type_id') ? ' has-error' : '' }}">
                            <label class="col-md-3 label-control" for="order_type_id">
                            {{__('content.hide_slider_based_on_order')}}
                            <i data-title="tooltip" data-placement="top" class="la la-question-circle text-info" data-original-title="{{ __('content.hint_to_hide_slider_based_on_order') }}"></i>
                            </label>
                            <div class="col-md-9">
                                <select name="order_type_id" class="form-control selectpicker"
                                    data-live-search="true" data-live-search-placeholder="{{ __('content.type') }}"
                                    title="{{ __('content.order_type') }}" data-actions-box="true">
                                    <option value="">{{ __('content.order_type') }}</option>
                                    @foreach ($order_types as $id => $name)
                                        <option value="{{ $id }}" @if ($id == $slider->order_type_id) selected @endif>
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('order_type_id'))
                                    <span class="help-block">
                                        <strong>{{ $errors->first('order_type_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        @if(in_array('alignment', $translatable_fields) || $slider->locale == 'en')
                            <div class="form-group row {{ $errors->has('alignment') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control" for="alignment">{{__('content.alignment')}}</label>
                                <div class="col-md-9">
                                    <div class="custom-control custom-radio">
                                        <input {{ $readonly ?? '' }} @if (old('alignment') && old('alignment') == 'left') checked @elseif ($slider->alignment == 'left') checked @endif value="left" type="radio" class="custom-control-input" id="alignment_left" name="alignment">
                                        <label class="custom-control-label" for="alignment_left">{{__('content.left')}}</label>
                                    </div>
                                    <div class="custom-control custom-radio">
                                        <input {{ $readonly ?? '' }} @if (old('alignment') && old('alignment') == 'center') checked @elseif ($slider->alignment == 'center') checked @endif value="center" type="radio" class="custom-control-input" id="alignment_center" name="alignment">
                                        <label class="custom-control-label" for="alignment_center">{{__('content.center')}}</label>
                                    </div>
                                    <div class="custom-control custom-radio">
                                        <input {{ $readonly ?? '' }} @if (old('alignment') && old('alignment') == 'right') checked @elseif ($slider->alignment == 'right') checked @endif value="right" type="radio" class="custom-control-input" id="alignment_right" name="alignment">
                                        <label class="custom-control-label" for="alignment_right">{{__('content.right')}}</label>
                                    </div>
                                    @if ($errors->has('alignment'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('alignment') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('websites', $translatable_fields) || $slider->locale == 'en')
                            <div class="form-group row {{ $errors->has('websites') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{__('content.make_it_visible_in') }} </label>
                                <div class="col-md-9">
                                    @foreach($all_websites as $website)
                                        <div class="custom-control custom-checkbox">
                                            <input {{ $readonly ?? '' }} @if(is_array($slider->websites) && in_array($website->id, $slider->websites)) checked @endif name="websites[]" value="{{$website->id}}" type="checkbox" class="custom-control-input" id="websites_{{$website->id}}">
                                            <label class="custom-control-label" for="websites_{{$website->id}}">{{$website->name}}</label>
                                        </div>
                                    @endforeach
                                    @if ($errors->has('websites'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('websites') }}</strong>
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(in_array('countries', $translatable_fields) || $slider->locale == 'en')
                            <div class="form-group row authorized_regions {{ $errors->has('countries') ? ' has-error' : '' }}">
                                <label class="col-md-3 label-control">{{__('content.authorized_regions')}}</label>
                                <div class="col-md-9">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="custom-control custom-checkbox custom-control-inline">
                                                <input type="checkbox" class="custom-control-input" id="all_countries" name="countries[]" value="all"
                                                       @if(old('countries') && in_array('all', old('countries')) || in_array('all', $slider->countries)) checked @endif>
                                                <label class="custom-control-label" for="all_countries">{{ __('content.all_countries') }}</label>
                                            </div>
                                            <div class="custom-control custom-checkbox custom-control-inline">
                                                <input type="checkbox" class="custom-control-input check_all" id="select_all_country">
                                                <label class="custom-control-label" for="select_all_country">{{ __('content.select_all') }}</label>
                                            </div>
                                        </div>
                                        @foreach($region_countries as $region => $countries)
                                            <div class="col-md-4 col-sm-6 col-xs-12 mt-2 mb-2 all_countries_checkboxes">
                                                <h5 class="text-uppercase"><strong>{{$region}}</strong></h5>
                                                <div class="custom-control custom-checkbox">
                                                    <input type="checkbox" class="custom-control-input check_regions" region="{{$region}}" id="select_{{str_replace(' ', '_', $region)}}">
                                                    <label class="custom-control-label" for="select_{{str_replace(' ', '_', $region)}}">{{__('content.select_all')}}</label>
                                                </div>
                                                @foreach($countries as $country)
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input all" id="country_ids_{{$country->id}}" name="countries[]"
                                                               value="{{$country->id}}" @if($slider->countries && (in_array($country->id, $slider->countries) || in_array('all', $slider->countries))) checked @endif region="{{$country->region}}">
                                                        <label class="custom-control-label" for="country_ids_{{$country->id}}">{{ $country->name }}</label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endforeach
                                    </div>
                                    @if ($errors->has('countries'))
                                        <span class="help-block">
                                            <strong>{{ $errors->first('countries') }}</strong>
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
